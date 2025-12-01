<?php

namespace anapril\parsermodule\Parser;

use anapril\parsermodule\DTO\GoodsItemDTO;
use anapril\parsermodule\DTO\LicenseDTO;
use anapril\parsermodule\DTO\VedRecordDTO;
use anapril\parsermodule\Utils\LoggerInterface;

class DTParser extends AbstractParser
{
    private array $allowedProcedureTypes;
    private array $allowedFTSDecisions;
    private string $allowedDocumentCode;

    protected const REQUIRED_NAMESPACES = [
        'ns' => 'urn:customs.ru:Information:CustomsDocuments:ESADout_CU:5.24.0',
        'catESAD_cu' => 'urn:customs.ru:CUESADCommonAggregateTypesCust:5.24.0',
        'cat_ru' => 'urn:customs.ru:CommonAggregateTypes:5.24.0',
        'gtd' => 'urn:customs.ru:Information:CustomsDocuments:GTDoutCustomsMark:5.24.0',
        'catESAD_ru' => 'urn:customs.ru:RUCommonAggregateTypes:5.24.0'
    ];

    public function __construct(LoggerInterface $logger)
    {
        parent::__construct($logger);

        $this->allowedProcedureTypes = $this->getAllowedSettings('procedure_types');
        $this->allowedFTSDecisions = $this->getAllowedSettings('fts_decisions');
        $this->allowedDocumentCode = $this->getAllowedSettings('document_codes')[0];
    }

    protected function parseData(\DOMDocument $xml): array
    {
        $xpath = $this->createXPath($xml);

        if (!$this->isValidProcedureType($xpath)) {
            $this->addWarning('Недопустимый вид томоженной процедуры');
            return [];
        }

        if (!$this->isValidFTSDecision($xpath)) {
            $this->addWarning('Недопустимый код решения ФТС');
            return [];
        }

        $goods = $this->parseGoods($xpath);

        if (empty($goods)) {
            $this->addWarning('В документе не найдено товарных позиций');
            return []; // Нет товарных позиций
        }

        return $goods; // Возвращаем массив с кол-вом элементов, равным кол-ву товарных позиций
    }

    private function parseGoods(\DOMXPath $xpath): array
    {
        // Базовые данные для каждого продукта
        $dealDate = $this->evaluateString($xpath, '//gtd:GTDoutCustomsMark/gtd:GTDID/cat_ru:RegistrationDate');
        $dealDate = $this->normalizeDate($dealDate);
        $declarationNumber = $this->formatDeclarationNumber($xpath);

        // Ищем все ESADout_CUGoods
        $goodsList = $xpath->query('//ns:ESADout_CUGoods');

        if ($goodsList->length === 0) {
            return [];
        }

        $result = [];

        // Собираем необходимую информацию в объект DTO
        foreach ($goodsList as $good) {
            $goodDetails = $this->getGoodDetails($good, $xpath);

            $goodsItem = new GoodsItemDTO($goodDetails['name'], $goodDetails['tnved']);

            $result[] = new VedRecordDTO(
                $dealDate,
                $declarationNumber,
                $goodsItem,
                $goodDetails['license']
            );
        }

        return $result;
    }

    private function getGoodDetails(\DOMElement $good, \DOMXPath $xpath): array
    {
        return [
            'name' => $this->getGoodName($good, $xpath),
            'tnved' => $this->getTnved($good, $xpath),
            'license' => $this->getLicenseData($good, $xpath)
        ];
    }

    //  Дата должна быть представлена в формате «dmy». Например: 10005030/111223/3331929
    private function formatDeclarationNumber(\DOMXPath $xpath): string
    {
        $customsCode = $this->evaluateString($xpath, '(//gtd:GTDoutCustomsMark/gtd:GTDID/cat_ru:CustomsCode)');
        $regDate = $this->evaluateString($xpath, '(//gtd:GTDoutCustomsMark/gtd:GTDID/cat_ru:RegistrationDate)');
        $gtdNumber = $this->evaluateString($xpath, '(//gtd:GTDoutCustomsMark/gtd:GTDID/cat_ru:GTDNumber)');

        if (empty($regDate) || !strtotime($regDate)) {
            $this->addError('Неверная дата для формирования номера декларации');
            return '';
        }

        $dateFormatted = date('dmy', strtotime($regDate));

        return "{$customsCode}/{$dateFormatted}/{$gtdNumber}";
    }

    private function getGoodName(\DOMElement $good, \DOMXPath $xpath): string
    {
        $preferredDescriptions = $xpath->query('./catESAD_cu:GoodsGroupDescription/catESAD_cu:GoodsDescription', $good);

        $resultParts = [];

        // Если есть описания в группах (множественность [0..n])
        if ($preferredDescriptions->length > 0) {
            foreach ($preferredDescriptions as $desc) {
                $text = trim($desc->nodeValue);
                if (!empty($text)) {
                    $resultParts[] = $text;
                }
            }
        } // Прямой GoodsDescription (множественность [1..n])
        else {
            $fallbackDescriptions = $xpath->query('./catESAD_cu:GoodsDescription', $good);

            // По ТЗ здесь множественность [1..n], так что должно быть хотя бы одно
            if ($fallbackDescriptions->length > 0) {
                foreach ($fallbackDescriptions as $desc) {
                    $text = trim($desc->nodeValue);
                    if (!empty($text)) {
                        $resultParts[] = $text;
                    }
                }
            } else {
                $this->addError('Наименование товара не указано');
            }
        }

        return implode('; ', $resultParts);
    }

    private function getTnved(\DOMElement $good, \DOMXPath $xpath): string
    {
        $tnved = $this->evaluateString($xpath, '(./catESAD_cu:GoodsTNVEDCode)', $good);
        $tnved = trim($tnved);

        if (empty($tnved)) {
            $this->addError('Код ТНВЭД не указан');
        }

        return $tnved;
    }

    private function getLicenseData(\DOMElement $good, \DOMXPath $xpath): LicenseDTO
    {
        $code = $this->allowedDocumentCode;

        $targetDocument = $xpath->query('./ns:ESADout_CUPresentedDocument[catESAD_cu:PresentedDocumentModeCode = "' . $code . '"]', $good)
            ->item(0);

        if (!$targetDocument) {
            return new LicenseDTO();
        }

        return new LicenseDTO(
            $this->evaluateString($xpath, '(./cat_ru:PrDocumentNumber)', $targetDocument),
            $this->normalizeDate($this->evaluateString($xpath, '(./cat_ru:PrDocumentDate)', $targetDocument)),
            $this->evaluateString($xpath, '(./cat_ru:PrDocumentName)', $targetDocument),
            $code
        );
    }

    private function isValidProcedureType(\DOMXPath $xpath): bool
    {
        $procedureType = $this->evaluateString($xpath, '(//ns:ESADout_CU/ns:CustomsModeCode)');
        $procedureType = trim($procedureType);

        if (!in_array($procedureType, $this->allowedProcedureTypes)) {
            return false;
        }

        return true;
    }

    private function isValidFTSDecision(\DOMXPath $xpath): bool
    {
        $ftsDecision = $this->evaluateString($xpath, '//gtd:GTDoutCustomsMark/gtd:GTDOutResolution/catESAD_ru:DecisionCode');
        $ftsDecision = trim($ftsDecision);

        if (!in_array($ftsDecision, $this->allowedFTSDecisions)) {
            return false;
        }

        return true;
    }
}
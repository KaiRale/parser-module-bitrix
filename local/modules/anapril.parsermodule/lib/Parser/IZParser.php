<?php
namespace anapril\parsermodule\Parser;

use anapril\parsermodule\DTO\ConclusionDTO;
use anapril\parsermodule\Services\ValidatorService;
use anapril\parsermodule\Utils\LoggerInterface;

class IZParser extends AbstractParser
{
    protected const REQUIRED_NAMESPACES = [
        'ns' => 'urn:customs.ru:Information:CustomsDocuments:FreeDoc:5.8.0',
    ];
    private ValidatorService $validator;

    public function __construct(LoggerInterface $logger, ValidatorService $validator = null)
    {
        parent::__construct($logger);
        $this->validator = $validator ?? new ValidatorService();
    }

    protected function parseData(\DOMDocument $xml): array
    {
        $xpath = $this->createXPath($xml);

        // Получаем все данные документа
        $conclusionData = $this->getConclusionData($xpath);

        // Проверка только на случай, если файл вообще есть
        if (!$this->validator->validateConclusion($conclusionData)) {
            $this->addError('Отсутствуют обязательные поля в заключении');
        }

        return [$conclusionData];
    }

    private function getConclusionData(\DOMXPath $xpath): ConclusionDTO
    {
        return new ConclusionDTO(
            $this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentHead/ns:DocumentNumber'),
            $this->normalizeDate($this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentHead/ns:DocumentDate')),
            $this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentBody/ns:TextSection[2]/ns:TextPara'),
            $this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentBody/ns:TextSection[5]/ns:TextPara'),
            $this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentBody/ns:TextSection[8]/ns:TextPara'),
            $this->evaluateString($xpath, '/ns:FreeDoc/ns:DocumentBody/ns:TextSection[3]/ns:TextPara')
        );
    }
}
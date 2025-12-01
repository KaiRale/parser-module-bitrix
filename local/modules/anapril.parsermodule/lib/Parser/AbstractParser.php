<?php

namespace anapril\parsermodule\Parser;

use anapril\parsermodule\utils\Helpers;
use anapril\parsermodule\Utils\LoggerInterface;

abstract class AbstractParser implements ParserInterface
{
    protected array $errors = [];
    protected LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function parse(string $xmlFilePath): array
    {
        $this->clearErrors();

        if (!$xml = $this->loadXml($xmlFilePath)) {
            return [];
        }

        $result = $this->parseData($xml);
        $this->logResult($result, $xmlFilePath);

        return $result;
    }

    abstract protected function parseData(\DOMDocument $xml): array;

    public function getErrors(): array
    {
        return $this->errors;
    }

    protected function loadXml(string $xmlFilePath): ?\DOMDocument
    {
        if (!file_exists($xmlFilePath)) {
            $error = "Файл не найден: {$xmlFilePath}";
            $this->errors[] = $error;
            $this->logger->error($error, ['file' => $xmlFilePath]);
            return null;
        }

        $xml = new \DOMDocument();
        $xml->preserveWhiteSpace = false;

        libxml_use_internal_errors(true);

        if (!$xml->load($xmlFilePath)) {
            $libxmlErrors = libxml_get_errors();
            $errorMessages = [];
            foreach ($libxmlErrors as $error) {
                $errorMsg = "XML Error: {$error->message} (line {$error->line})";
                $errorMessages[] = $errorMsg;
                $this->errors[] = $errorMsg;
            }
            libxml_clear_errors();

            $this->logger->error("Неподходящий XML файл: ошибки парсинга", [
                'file' => $xmlFilePath,
                'errors' => $errorMessages
            ]);

            return null;
        }

        return $xml;
    }

    protected function addError(string $error, array $context = []): void
    {
        $this->errors[] = $error;
        $this->logger->error($error, $context);
    }

    protected function addWarning(string $warning, array $context = []): void
    {
        $this->logger->warning($warning, $context);
    }

    protected function clearErrors(): void
    {
        $this->errors = [];
    }

    /**
     * Проверка наличия валидных записей и логирование предупреждения если их нет
     */
    protected function logResult(array $records, string $filePath): array
    {
        if (empty($records)) {
            $this->addWarning("В файле нет записей, удовлетворяющих условиям", [
                'file' => $filePath,
                'valid_records' => 0
            ]);
        } else {
            $this->logger->info("Найдено валидных записей: " . count($records), [
                'file' => $filePath,
                'valid_records' => count($records)
            ]);
        }

        return $records;
    }

    protected function evaluateString(\DOMXPath $xpath, string $expression, \DOMNode $context = null): string
    {
        $result = $xpath->evaluate(sprintf('string(%s)', $expression), $context);
        return trim($result ?? '');
    }

    protected function normalizeDate(?string $date): string
    {
        if (empty($date)) {
            return '';
        }

        try {
            $dateTime = \DateTimeImmutable::createFromFormat('Y-m-d', $date);
            return $dateTime ? $dateTime->format('Y-m-d') : '';
        } catch (\Exception $e) {
            $this->addWarning("Неверный формат даты: {$date}");
            return '';
        }
    }

    protected function getAllowedSettings(string $name): array
    {
        $settings = \COption::GetOptionString(Helpers::MODULE_ID, $name);
        $settings = explode(',', str_replace(' ', '', $settings));

        return $settings ?? [];
    }

    protected function createXPath(\DOMDocument $xml): \DOMXPath
    {
        $xpath = new \DOMXPath($xml);

        if (defined('static::REQUIRED_NAMESPACES')) {
            $this->registerNamespaces($xpath, static::REQUIRED_NAMESPACES);
        }

        return $xpath;
    }

    protected function registerNamespaces(\DOMXPath $xpath, array $namespaces): void
    {
        foreach ($namespaces as $prefix => $namespace) {
            $xpath->registerNamespace($prefix, $namespace);
        }
    }
}
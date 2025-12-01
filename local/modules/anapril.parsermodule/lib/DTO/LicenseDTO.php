<?php

namespace anapril\parsermodule\DTO;

class LicenseDTO
{
    public function __construct(
        public readonly ?string $number = null,
        public readonly ?string $date = null,
        public readonly ?string $name = null,
        public readonly ?string $modeCode = null
    ) {}

    public function toArray(): array
    {
        return [
            'DOCUMENT_NUMBER' => $this->number,
            'DOCUMENT_DATE' => $this->date,
            'DOCUMENT_NAME' => $this->name,
            'DOCUMENT_MODE_CODE' => $this->modeCode
        ];
    }
}
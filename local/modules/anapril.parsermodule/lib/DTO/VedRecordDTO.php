<?php

namespace anapril\parsermodule\DTO;

class VedRecordDTO
{
    public function __construct(
        public readonly string $dateDeal,
        public readonly string $declarationNumber,
        public readonly GoodsItemDTO $goods,
        public readonly LicenseDTO $licenses
    ) {}

    public function toArray(): array
    {
        return [
            'DATE_DEAL' => $this->dateDeal,
            'DECLARATION_NUMBER' => $this->declarationNumber,
            'GOODS' => $this->goods->toArray(),
            'LICENSE' => $this->licenses->toArray()
        ];
    }
}
<?php

namespace anapril\parsermodule\DTO;

class ConclusionDTO
{
    public function __construct(
        public readonly ?string $permitNumber = null,
        public readonly ?string $permitDate = null,
        public readonly ?string $contract = null,
        public readonly ?string $recipient = null,
        public readonly ?string $permitResult = null,
        public readonly ?string $operationInfo = null
    ){}

    public function toArray(): array
    {
        return [
            'PERMIT_NUMBER' => $this->permitNumber,
            'PERMIT_DATE' => $this->permitDate,
            'CONTRACT' => $this->contract,
            'RECIPIENT' => $this->recipient,
            'PERMIT_RESULT' => $this->permitResult,
            'OPERATION_INFO' => $this->operationInfo
        ];
    }
}
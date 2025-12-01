<?php

namespace anapril\parsermodule\Services;

use anapril\parsermodule\DTO\ConclusionDTO;

class ValidatorService
{
    public function validateConclusion(ConclusionDTO $dto): bool
    {
        $fields = [
            'permitNumber' => $dto->permitNumber,
            'permitDate' => $dto->permitDate,
            'contract' => $dto->contract,
            'recipient' => $dto->recipient,
            'permitResult' => $dto->permitResult,
            'operationInfo' => $dto->operationInfo,
        ];

        foreach ($fields as $value) {
            if (empty($value)) {
                return false;
            }
        }

        return true;
    }
}
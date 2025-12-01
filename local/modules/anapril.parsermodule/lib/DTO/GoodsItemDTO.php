<?php

namespace anapril\parsermodule\DTO;

class GoodsItemDTO
{
    public function __construct(
        public readonly string $goodsName,
        public readonly string $tnved,
        public readonly string $goodsFuncDetail = '',
        public readonly ?string $permitNumber = null,
        public readonly ?string $permitDate = null,
        public readonly ?string $contract = null,
        public readonly ?string $recipient = null,
        public readonly ?string $permitResult = null,
        public readonly ?string $operationInfo = null
    ) {}

    public function toArray(): array
    {
        return [
            'GOODS_NAME' => $this->goodsName,
            'TNVED' => $this->tnved,
            'GOODS_FUNC_DETAIL' => $this->goodsFuncDetail,
            'PERMIT_NUMBER' => $this->permitNumber,
            'PERMIT_DATE' => $this->permitDate,
            'CONTRACT' => $this->contract,
            'RECIPIENT' => $this->recipient,
            'PERMIT_RESULT' => $this->permitResult,
            'OPERATION_INFO' => $this->operationInfo
        ];
    }
}
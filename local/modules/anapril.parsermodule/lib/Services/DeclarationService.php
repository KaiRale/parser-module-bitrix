<?php

namespace anapril\parsermodule\Services;

use anapril\parsermodule\DTO\ConclusionDTO;
use anapril\parsermodule\DTO\GoodsItemDTO;
use anapril\parsermodule\DTO\VedRecordDTO;

class DeclarationService
{
    // Подтягиваем информцию для продуктов из распарсенного файла ИЗ
    public function enrichDeclarationWithConclusion(array $declarationItems, ConclusionDTO $izData): array
    {
        return array_map(
            fn(VedRecordDTO $item) => $this->enrichVedRecord($item, $izData),
            $declarationItems
        );
    }

    private function enrichVedRecord(VedRecordDTO $record, ConclusionDTO $izData): VedRecordDTO
    {
        return new VedRecordDTO(
            $record->dateDeal,
            $record->declarationNumber,
            $this->enrichGoodsItem($record->goods, $izData),
            $record->licenses
        );
    }

    private function enrichGoodsItem(GoodsItemDTO $goods, ConclusionDTO $izData): GoodsItemDTO
    {
        return new GoodsItemDTO(
            $goods->goodsName,
            $goods->tnved,
            $goods->goodsFuncDetail,
            $izData->permitNumber,
            $izData->permitDate,
            $izData->contract,
            $izData->recipient,
            $izData->permitResult,
            $izData->operationInfo
        );
    }
}
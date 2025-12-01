<?php
namespace anapril\parsermodule;

use anapril\parsermodule\DTO\ConclusionDTO;
use anapril\parsermodule\DTO\VedRecordDTO;
use anapril\parsermodule\Parser\DTParser;
use anapril\parsermodule\Parser\IZParser;
use anapril\parsermodule\Services\DeclarationService;
use anapril\parsermodule\Utils\Logger;

/** Точка входа в модуль */
class ParserModule
{
    private DTParser $dtParser;
    private IZParser $izParser;
    private DeclarationService $declarationService;

    public function __construct()
    {
        $logger = new Logger();

        $this->dtParser = new DTParser($logger);
        $this->izParser = new IZParser($logger);
        $this->declarationService = new DeclarationService();
    }

    /** Основной метод парсинга */
    public function parseDeclaration(string $dtXmlPath, string $izXmlPath): array
    {
        // Парсим основную ДТ
        $DTResult = $this->dtParser->parse($dtXmlPath);

        if (empty($DTResult)) {
            return [];
        }

        // В последствии путь к IZ будет подтягиваться из БД
        $IZResult = $this->izParser->parse($izXmlPath);

        if (count($IZResult)>0 && $IZResult[0] instanceof ConclusionDTO) {
            $DTResult = $this->declarationService->enrichDeclarationWithConclusion(
                $DTResult,
                $IZResult[0]
            );
        }

        return array_map(
            fn(VedRecordDTO $item) => $item->toArray(),
            $DTResult
        );
    }
}

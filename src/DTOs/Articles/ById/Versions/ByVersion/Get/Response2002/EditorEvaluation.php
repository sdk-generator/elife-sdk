<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002;

use \ElifeSDK\Collections\GetArticlesByIdVersionsByVersionResponse2002EditorEvaluationContent;
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class EditorEvaluation extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002EditorEvaluationContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;
}

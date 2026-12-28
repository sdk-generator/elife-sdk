<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson;

use \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\EditorEvaluation\Content;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class EditorEvaluation extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;
}

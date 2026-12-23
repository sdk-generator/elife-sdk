<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticleVoRSnippet9da0b1b187;

use \ElifeSDK\Collections\{
    ArticleVoRSnippet9da0b1b187ElifeAssessmentContent, ArticleVoRSnippet9da0b1b187ElifeAssessmentSignificance,
    ArticleVoRSnippet9da0b1b187ElifeAssessmentStrength
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ElifeAssessment extends DTO
{
    #[Required, Items(min: 1)]
    public ArticleVoRSnippet9da0b1b187ElifeAssessmentContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;

    public ArticleVoRSnippet9da0b1b187ElifeAssessmentSignificance $significance;

    #[Items(min: 1)]
    public ArticleVoRSnippet9da0b1b187ElifeAssessmentStrength $strength;

    #[Required, Length(min: 1)]
    public string $title;
}

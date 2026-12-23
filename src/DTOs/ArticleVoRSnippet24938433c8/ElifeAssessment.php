<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticleVoRSnippet24938433c8;

use \ElifeSDK\Collections\{
    ArticleVoRSnippet24938433c8ElifeAssessmentContent, ArticleVoRSnippet24938433c8ElifeAssessmentSignificance,
    ArticleVoRSnippet24938433c8ElifeAssessmentStrength
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ElifeAssessment extends DTO
{
    #[Required, Items(min: 1)]
    public ArticleVoRSnippet24938433c8ElifeAssessmentContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;

    public ArticleVoRSnippet24938433c8ElifeAssessmentSignificance $significance;

    #[Items(min: 1)]
    public ArticleVoRSnippet24938433c8ElifeAssessmentStrength $strength;

    #[Required, Length(min: 1)]
    public string $title;
}

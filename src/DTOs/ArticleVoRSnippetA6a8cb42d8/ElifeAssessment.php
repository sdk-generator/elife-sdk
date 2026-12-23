<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticleVoRSnippetA6a8cb42d8;

use \ElifeSDK\Collections\{
    ArticleVoRSnippetA6a8cb42d8ElifeAssessmentContent, ArticleVoRSnippetA6a8cb42d8ElifeAssessmentSignificance,
    ArticleVoRSnippetA6a8cb42d8ElifeAssessmentStrength
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ElifeAssessment extends DTO
{
    #[Required, Items(min: 1)]
    public ArticleVoRSnippetA6a8cb42d8ElifeAssessmentContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;

    public ArticleVoRSnippetA6a8cb42d8ElifeAssessmentSignificance $significance;

    #[Items(min: 1)]
    public ArticleVoRSnippetA6a8cb42d8ElifeAssessmentStrength $strength;

    #[Required, Length(min: 1)]
    public string $title;
}

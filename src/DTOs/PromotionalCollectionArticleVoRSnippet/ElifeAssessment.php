<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionArticleVoRSnippet;

use \ElifeSDK\Collections\PromotionalCollectionArticleVoRSnippet\ElifeAssessment\{Content, Significance, Strength};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ElifeAssessment extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $scietyUri;

    public Significance $significance;

    #[Length(min: 1)]
    public Strength $strength;

    #[Required, Length(min: 1)]
    public string $title;
}

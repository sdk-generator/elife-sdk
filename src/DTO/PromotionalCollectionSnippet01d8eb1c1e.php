<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\PromotionalCollectionSnippet01d8eb1c1eSubjects;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionSnippet01d8eb1c1e extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public PromotionalCollectionSnippet01d8eb1c1eImage $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public PromotionalCollectionSnippet01d8eb1c1eSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

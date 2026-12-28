<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollections\Get;

use \ElifeSDK\Collections\PromotionalCollectionSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public PromotionalCollectionSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

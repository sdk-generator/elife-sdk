<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Collections\Get;

use \ElifeSDK\Collections\GetCollectionsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetCollectionsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

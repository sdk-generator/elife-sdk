<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetPromotionalCollectionsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class GetPromotionalCollectionsResponse200 extends DTO
{
    #[Required]
    public GetPromotionalCollectionsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

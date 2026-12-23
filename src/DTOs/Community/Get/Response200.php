<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Community\Get;

use \ElifeSDK\Collections\GetCommunityResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetCommunityResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Covers\Get;

use \ElifeSDK\Collections\GetCoversResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetCoversResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetPressPackagesResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class GetPressPackagesResponse200 extends DTO
{
    #[Required]
    public GetPressPackagesResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

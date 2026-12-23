<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetLabsPostsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class GetLabsPostsResponse200 extends DTO
{
    #[Required]
    public GetLabsPostsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetSubjectsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class GetSubjectsResponse200 extends DTO
{
    #[Required]
    public GetSubjectsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

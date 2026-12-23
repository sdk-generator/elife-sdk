<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\Get;

use \ElifeSDK\Collections\GetInterviewsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetInterviewsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

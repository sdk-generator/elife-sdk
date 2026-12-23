<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\JobAdverts\Get;

use \ElifeSDK\Collections\GetJobAdvertsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetJobAdvertsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

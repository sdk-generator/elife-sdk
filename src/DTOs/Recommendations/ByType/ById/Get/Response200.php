<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get;

use \ElifeSDK\Collections\GetRecommendationsByTypeByIdResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetRecommendationsByTypeByIdResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

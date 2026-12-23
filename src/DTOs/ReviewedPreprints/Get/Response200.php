<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ReviewedPreprints\Get;

use \ElifeSDK\Collections\GetReviewedPreprintsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetReviewedPreprintsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

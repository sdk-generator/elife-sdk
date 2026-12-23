<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Annotations\Get;

use \ElifeSDK\Collections\GetAnnotationsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true,"allOf":[{"items":{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}}]}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetAnnotationsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetAnnualReportsResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class GetAnnualReportsResponse200 extends DTO
{
    #[Required]
    public GetAnnualReportsResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

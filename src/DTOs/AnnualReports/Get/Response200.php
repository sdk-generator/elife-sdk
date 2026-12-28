<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AnnualReports\Get;

use \ElifeSDK\Collections\AnnualReportArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public AnnualReportArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

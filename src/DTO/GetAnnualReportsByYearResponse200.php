<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class GetAnnualReportsByYearResponse200 extends DTO
{
    public string $impactStatement;

    public string $pdf;

    #[Required, Length(min: 1)]
    public string $title;

    #[Required]
    public string $uri;

    #[Required, Range(min: 2012)]
    public int $year;
}

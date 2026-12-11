<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\AnnualReport> */
final class AnnualReportArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AnnualReport::class;
}

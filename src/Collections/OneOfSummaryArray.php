<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\OneOfSummary> */
final class OneOfSummaryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfSummary::class;
}

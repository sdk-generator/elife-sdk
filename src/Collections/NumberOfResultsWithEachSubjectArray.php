<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\NumberOfResultsWithEachSubject> */
final class NumberOfResultsWithEachSubjectArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\NumberOfResultsWithEachSubject::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Enums\SignificanceEnum> */
final class SignificanceEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Enums\SignificanceEnum::class;
}

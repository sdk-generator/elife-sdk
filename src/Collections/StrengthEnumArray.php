<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Enums\StrengthEnum> */
final class StrengthEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Enums\StrengthEnum::class;
}

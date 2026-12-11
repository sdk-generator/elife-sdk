<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\OneOfAcknowledgements> */
final class OneOfAcknowledgementsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfAcknowledgements::class;
}

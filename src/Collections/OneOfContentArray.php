<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\OneOfContent> */
final class OneOfContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\OneOfContent::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Reviewer> */
final class ReviewerArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Reviewer::class;
}

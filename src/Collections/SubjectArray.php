<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Subject> */
final class SubjectArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Subject::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\JobAdvertSnippet> */
final class JobAdvertSnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\JobAdvertSnippet::class;
}

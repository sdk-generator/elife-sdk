<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\SubjectSnippet> */
final class SubjectSnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\SubjectSnippet::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Collection;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Collection\Snippet> */
final class SnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Collection\Snippet::class;
}

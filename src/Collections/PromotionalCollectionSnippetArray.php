<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\PromotionalCollectionSnippet> */
final class PromotionalCollectionSnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PromotionalCollectionSnippet::class;
}

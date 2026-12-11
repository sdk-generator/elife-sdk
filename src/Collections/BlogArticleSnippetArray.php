<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\BlogArticleSnippet> */
final class BlogArticleSnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\BlogArticleSnippet::class;
}

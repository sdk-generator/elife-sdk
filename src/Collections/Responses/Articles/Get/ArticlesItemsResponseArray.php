<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Articles\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Articles\Get\ArticlesItemsResponse> */
final class ArticlesItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Articles\Get\ArticlesItemsResponse::class;
}

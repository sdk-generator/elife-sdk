<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Search\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Search\Get\SearchItemsResponse> */
final class SearchItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Search\Get\SearchItemsResponse::class;
}

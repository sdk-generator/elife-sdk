<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Covers\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Covers\Get\CoversItemsResponse> */
final class CoversItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Covers\Get\CoversItemsResponse::class;
}

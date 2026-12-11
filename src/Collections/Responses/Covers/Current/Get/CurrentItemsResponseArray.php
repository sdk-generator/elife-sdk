<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Covers\Current\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Covers\Current\Get\CurrentItemsResponse> */
final class CurrentItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Covers\Current\Get\CurrentItemsResponse::class;
}

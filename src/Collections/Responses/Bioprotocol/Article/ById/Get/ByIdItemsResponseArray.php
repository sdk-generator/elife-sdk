<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Bioprotocol\Article\ById\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Bioprotocol\Article\ById\Get\ByIdItemsResponse> */
final class ByIdItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Bioprotocol\Article\ById\Get\ByIdItemsResponse::class;
}

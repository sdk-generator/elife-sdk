<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Recommendations\ByType\ById\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Recommendations\ByType\ById\Get\ByIdItemsResponse> */
final class ByIdItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Recommendations\ByType\ById\Get\ByIdItemsResponse::class;
}

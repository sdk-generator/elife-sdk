<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Community\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Community\Get\CommunityItemsResponse> */
final class CommunityItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Community\Get\CommunityItemsResponse::class;
}

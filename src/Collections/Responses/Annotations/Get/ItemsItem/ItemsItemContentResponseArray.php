<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Annotations\Get\ItemsItem;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Annotations\Get\ItemsItem\ItemsItemContentResponse> */
final class ItemsItemContentResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Annotations\Get\ItemsItem\ItemsItemContentResponse::class;
}

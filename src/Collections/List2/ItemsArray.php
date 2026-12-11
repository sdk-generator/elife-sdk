<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\List2;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\List2\ItemsDTO> */
final class ItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\List2\ItemsDTO::class;
}

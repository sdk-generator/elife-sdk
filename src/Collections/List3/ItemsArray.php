<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\List3;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\List3\ItemsDTO> */
final class ItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\List3\ItemsDTO::class;
}

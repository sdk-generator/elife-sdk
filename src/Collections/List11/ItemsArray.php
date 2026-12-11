<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\List11;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\List11\ItemsDTO> */
final class ItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\List11\ItemsDTO::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\ListDTO;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\ListDTO\ItemsDTO> */
final class ItemsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\ListDTO\ItemsDTO::class;
}

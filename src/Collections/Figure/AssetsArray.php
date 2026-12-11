<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Figure;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Figure\AssetsDTO> */
final class AssetsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Figure\AssetsDTO::class;
}

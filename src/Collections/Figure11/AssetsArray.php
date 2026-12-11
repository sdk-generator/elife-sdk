<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Figure11;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Figure11\AssetsDTO> */
final class AssetsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Figure11\AssetsDTO::class;
}

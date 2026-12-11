<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding2;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Funding2\AwardsDTO> */
final class AwardsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding2\AwardsDTO::class;
}

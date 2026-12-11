<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Funding\AwardsDTO> */
final class AwardsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding\AwardsDTO::class;
}

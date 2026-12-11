<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Has\Caption;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Has\Caption\CaptionDTO> */
final class CaptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Has\Caption\CaptionDTO::class;
}

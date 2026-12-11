<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Asset\File;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Asset\File\CaptionDTO> */
final class CaptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Asset\File\CaptionDTO::class;
}

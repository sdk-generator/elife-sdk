<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Asset\File3;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Asset\File3\CaptionDTO> */
final class CaptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Asset\File3\CaptionDTO::class;
}

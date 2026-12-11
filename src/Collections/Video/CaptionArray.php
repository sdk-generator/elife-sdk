<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Video;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Video\CaptionDTO> */
final class CaptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Video\CaptionDTO::class;
}

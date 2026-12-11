<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Video;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Video\SourcesDTO> */
final class SourcesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Video\SourcesDTO::class;
}

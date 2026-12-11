<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Excerpt\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt\ContentDTO::class;
}

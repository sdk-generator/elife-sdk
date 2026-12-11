<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt2;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Excerpt2\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt2\ContentDTO::class;
}

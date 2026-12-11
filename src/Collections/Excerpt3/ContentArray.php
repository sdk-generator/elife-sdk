<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt3;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Excerpt3\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Excerpt3\ContentDTO::class;
}

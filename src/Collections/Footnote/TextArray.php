<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Footnote;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Footnote\TextDTO> */
final class TextArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Footnote\TextDTO::class;
}

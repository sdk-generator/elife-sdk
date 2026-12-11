<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Footnote> */
final class FootnoteArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Footnote::class;
}

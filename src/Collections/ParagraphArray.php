<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Paragraph> */
final class ParagraphArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Paragraph::class;
}

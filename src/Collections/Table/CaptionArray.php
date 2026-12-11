<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Table;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Table\CaptionDTO> */
final class CaptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Table\CaptionDTO::class;
}

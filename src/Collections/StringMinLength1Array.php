<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class StringMinLength1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'minLength' => 1,
    ];
}

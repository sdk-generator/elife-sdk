<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<string> */
final class PhoneNumbersArray extends \TypedArray\TypedArray
{
    protected string $expected_type = 'string';
    protected array $item_rules = [
        'pattern' => '^\\+[0-9]{8,15}(;ext=[0-9]+)?$',
    ];
}

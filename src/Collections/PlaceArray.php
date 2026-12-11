<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Place> */
final class PlaceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Place::class;
}

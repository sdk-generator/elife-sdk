<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Asset;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Asset\File> */
final class FileArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Asset\File::class;
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\DataSet> */
final class DataSetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\DataSet::class;
}

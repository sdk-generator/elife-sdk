<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Has;

/**
 * Has attribution
 */
class Attribution extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\StringArray $attribution;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribution' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->attribution = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

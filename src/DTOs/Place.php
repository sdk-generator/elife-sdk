<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Place
 */
final class Place extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\Address $address;
    public \ElifeSDK\Collections\StringMinLength1Array $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \ElifeSDK\DTOs\Address($value) : parent::assignMember($name, $value),
            'name' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->name = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Address
 */
final class Address extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'components',
        'formatted',
    ];

    protected const array VALIDATION = [
        'formatted' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\AddressComponents $components;
    public \ElifeSDK\Collections\StringMinLength1Array $formatted {
        set {
            $this->assigning('formatted', $value);
            $this->formatted = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'components' => $value instanceof \stdClass ? $this->components = new \ElifeSDK\DTOs\AddressComponents($value) : parent::assignMember($name, $value),
            'formatted' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->formatted = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

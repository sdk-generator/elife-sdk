<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Address components
 */
final class AddressComponents extends \SDKGenerator\Runtime\DTO
{
    protected const array MODEL_VALIDATION = [
        'minProperties' => 1,
    ];

    protected const array VALIDATION = [
        'country' => [
            'minLength' => 1,
        ],
        'postalCode' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\StringMinLength1Array $area;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public \ElifeSDK\Collections\StringMinLength1Array $locality;
    public string $postalCode {
        set {
            $this->assigning('postalCode', $value);
            $this->postalCode = $value;
        }
    }
    public \ElifeSDK\Collections\StringMinLength1Array $streetAddress;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'area' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->area = $list : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'locality' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->locality = $list : parent::assignMember($name, $value),
            'postalCode' => is_string($value) ? $this->postalCode = $value : parent::assignMember($name, $value),
            'streetAddress' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->streetAddress = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

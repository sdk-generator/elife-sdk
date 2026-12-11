<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\PressPackages\ById\Get\AllOfResponse;

final class MediaContactsResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'orcid' => [
            'pattern' => '^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$',
        ],
    ];

    public \ElifeSDK\Collections\PlaceArray $affiliations;
    public \TypedArray\StringArray $emailAddresses;
    public \ElifeSDK\DTOs\Name $name;
    public string $orcid {
        set {
            $this->assigning('orcid', $value);
            $this->orcid = $value;
        }
    }
    public \ElifeSDK\Collections\PhoneNumbersArray $phoneNumbers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'affiliations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->affiliations = new \ElifeSDK\Collections\PlaceArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Place::class)) : parent::assignMember($name, $value),
            'emailAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->emailAddresses = $list : parent::assignMember($name, $value),
            'name' => $value instanceof \stdClass ? $this->name = new \ElifeSDK\DTOs\Name($value) : parent::assignMember($name, $value),
            'orcid' => is_string($value) ? $this->orcid = $value : parent::assignMember($name, $value),
            'phoneNumbers' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\PhoneNumbersArray::class, 'string')) !== null ? $this->phoneNumbers = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

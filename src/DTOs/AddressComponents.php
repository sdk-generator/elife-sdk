<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AddressComponents extends DTO
{
    public Strings $area;

    #[Length(min: 1)]
    public string $country;

    public Strings $locality;

    #[Length(min: 1)]
    public string $postalCode;

    public Strings $streetAddress;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Place extends DTO
{
    public Address $address;

    #[Required, Length(min: 1)]
    public Strings $name;
}

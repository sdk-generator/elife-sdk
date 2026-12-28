<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[Required]
    public AddressComponents $components;

    #[Required, Length(min: 1)]
    public Strings $formatted;
}

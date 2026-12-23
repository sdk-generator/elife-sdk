<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[Required]
    public AddressComponents $components;

    #[Required, Items(min: 1)]
    public Strings $formatted;
}

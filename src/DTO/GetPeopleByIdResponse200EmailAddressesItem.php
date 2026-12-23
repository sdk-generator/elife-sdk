<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\Access;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetPeopleByIdResponse200EmailAddressesItem extends DTO
{
    #[Required]
    public Access $access;

    #[Required]
    public string $value;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\AccessLevel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetProfilesByIdResponse200EmailAddressesItem extends DTO
{
    #[Required]
    public AccessLevel $access;

    #[Required]
    public string $value;
}

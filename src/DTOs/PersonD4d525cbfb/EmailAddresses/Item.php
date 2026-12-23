<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PersonD4d525cbfb\EmailAddresses;

use \ElifeSDK\Enums\Access;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public Access $access;

    #[Required]
    public string $value;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PersonD4d525cbfb\EmailAddresses;

use \ElifeSDK\Enums\PersonD4d525cbfb\EmailAddresses\ItemAccess;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public ItemAccess $access;

    #[Required]
    public string $value;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\People\ById\Get\Response200\EmailAddresses;

use \ElifeSDK\Enums\People\ById\Get\Response200\EmailAddresses\ItemAccess;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public ItemAccess $access;

    #[Required]
    public string $value;
}

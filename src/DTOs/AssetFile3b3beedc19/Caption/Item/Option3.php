<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AssetFile3b3beedc19\Caption\Item;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\AssetFile3b3beedc19\Caption\Item\Option3Type;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public Strings $tables;

    public Option3Type $type;
}

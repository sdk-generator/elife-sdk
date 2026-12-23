<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AssetFile2d4fe0e030\Caption\Item;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\AssetFile2d4fe0e030\Caption\Item\Option4Type;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public Strings $tables;

    public Option4Type $type;
}

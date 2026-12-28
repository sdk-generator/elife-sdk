<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionAssetFile\Caption\Item;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\PromotionalCollectionTableType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public Strings $tables;

    public PromotionalCollectionTableType $type;
}

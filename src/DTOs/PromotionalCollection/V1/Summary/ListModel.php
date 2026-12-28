<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollection\V1\Summary;

use \ElifeSDK\Collections\PromotionalCollection\V1\Summary\ListModel\Items;
use \ElifeSDK\Enums\ContentListPrefix;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListModel extends DTO
{
    #[Required, Length(min: 1)]
    public Items $items;

    #[Required]
    public ContentListPrefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

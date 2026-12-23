<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ListEc02591246Items;
use \ElifeSDK\Enums\Prefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListEc02591246 extends DTO
{
    #[Required, Items(min: 1)]
    public ListEc02591246Items $items;

    #[Required]
    public Prefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

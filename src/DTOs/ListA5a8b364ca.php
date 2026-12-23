<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ListA5a8b364caItems;
use \ElifeSDK\Enums\ListA5a8b364caPrefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListA5a8b364ca extends DTO
{
    #[Required, Items(min: 1)]
    public ListA5a8b364caItems $items;

    #[Required]
    public ListA5a8b364caPrefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

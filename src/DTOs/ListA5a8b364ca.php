<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ListA5a8b364caItems;
use \ElifeSDK\Enums\Prefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListA5a8b364ca extends DTO
{
    #[Required, Items(min: 1)]
    public ListA5a8b364caItems $items;

    #[Required]
    public Prefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

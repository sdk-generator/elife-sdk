<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ListF02a5038baItems;
use \ElifeSDK\Enums\Prefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListF02a5038ba extends DTO
{
    #[Required, Items(min: 1)]
    public ListF02a5038baItems $items;

    #[Required]
    public Prefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ListD2263559aaItems;
use \ElifeSDK\Enums\ListD2263559aaPrefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListD2263559aa extends DTO
{
    #[Required, Items(min: 1)]
    public ListD2263559aaItems $items;

    #[Required]
    public ListD2263559aaPrefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

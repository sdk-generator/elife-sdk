<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\List959940d20bItems;
use \ElifeSDK\Enums\Prefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class List959940d20b extends DTO
{
    #[Required, Items(min: 1)]
    public List959940d20bItems $items;

    #[Required]
    public Prefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

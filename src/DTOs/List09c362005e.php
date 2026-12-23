<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\List09c362005eItems;
use \ElifeSDK\Enums\List09c362005ePrefix;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class List09c362005e extends DTO
{
    #[Required, Items(min: 1)]
    public List09c362005eItems $items;

    #[Required]
    public List09c362005ePrefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Figure7fe0ae36c6Assets;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Figure7fe0ae36c6 extends DTO
{
    #[Required, Items(min: 1)]
    public Figure7fe0ae36c6Assets $assets;

    #[Wire('type')]
    public const string TYPE = 'figure';
}

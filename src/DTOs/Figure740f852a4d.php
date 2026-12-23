<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Figure740f852a4dAssets;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Figure740f852a4d extends DTO
{
    #[Required, Items(min: 1)]
    public Figure740f852a4dAssets $assets;

    #[Wire('type')]
    public const string TYPE = 'figure';
}

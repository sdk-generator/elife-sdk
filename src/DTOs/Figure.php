<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Figure\Assets;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Figure extends DTO
{
    #[Required, Length(min: 1)]
    public Assets $assets;

    #[Wire('type')]
    public const string TYPE = 'figure';
}

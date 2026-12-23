<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\FigureC76c49bbcfAssets;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class FigureC76c49bbcf extends DTO
{
    #[Required, Items(min: 1)]
    public FigureC76c49bbcfAssets $assets;

    #[Wire('type')]
    public const string TYPE = 'figure';
}

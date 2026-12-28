<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ContentFigure\Assets;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ContentFigure extends DTO
{
    #[Required, Length(min: 1)]
    public Assets $assets;

    #[Wire('type')]
    public const string TYPE = 'figure';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AssetFile3b3beedc19Caption;
use \SDKRuntime\Attributes\{Items, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class YouTubeVideoEed28413cb extends DTO
{
    #[Items(min: 1)]
    public AssetFile3b3beedc19Caption $caption;

    #[Length(min: 1)]
    public string $title;

    #[Required, Range(min: 1)]
    public int $height;

    #[Required]
    public string $id;

    #[Wire('type')]
    public const string TYPE = 'youtube';

    #[Required, Range(min: 1)]
    public int $width;
}

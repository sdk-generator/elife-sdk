<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionAssetFile\Caption;
use \SDKRuntime\Attributes\{Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionYouTubeVideo extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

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

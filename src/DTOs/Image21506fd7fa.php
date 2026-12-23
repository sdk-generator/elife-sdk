<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AssetFile2d4fe0e030Caption;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Image21506fd7fa extends DTO
{
    #[Items(min: 1)]
    public AssetFile2d4fe0e030Caption $caption;

    #[Length(min: 1)]
    public string $title;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public IIIFImage7d42962876 $image;

    public bool $inline;

    #[Wire('type')]
    public const string TYPE = 'image';
}

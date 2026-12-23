<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AssetFile3b3beedc19Caption;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Image5c16211671 extends DTO
{
    #[Items(min: 1)]
    public AssetFile3b3beedc19Caption $caption;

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

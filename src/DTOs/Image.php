<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AssetFile\Caption;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public IIIFImage $image;

    public bool $inline;

    #[Wire('type')]
    public const string TYPE = 'image';
}

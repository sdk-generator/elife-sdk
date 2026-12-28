<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Collections\PromotionalCollectionAssetFile\Caption;
use \ElifeSDK\Collections\PromotionalCollectionVideo\Sources;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionVideo extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public bool $autoplay;

    #[Required, Range(min: 1)]
    public int $height;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public bool $loop;

    public IIIFImage $placeholder;

    #[Required, Length(min: 1)]
    public Sources $sources;

    #[Wire('type')]
    public const string TYPE = 'video';

    #[Required, Range(min: 1)]
    public int $width;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionFigure\Assets\Item;

use \ElifeSDK\Collections\PromotionalCollectionAssetFileArray;
use \ElifeSDK\Collections\PromotionalCollectionAssetFile\Caption;
use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public IIIFImage $image;

    public false $inline;

    #[Wire('type')]
    public const string TYPE = 'image';

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public PromotionalCollectionAssetFileArray $sourceData;
}

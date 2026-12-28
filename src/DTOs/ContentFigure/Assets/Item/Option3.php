<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ContentFigure\Assets\Item;

use \ElifeSDK\Collections\{ContentAssetFileArray, Strings};
use \ElifeSDK\Collections\AssetFile\Caption;
use \ElifeSDK\Collections\Video\Sources;
use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public bool $autoplay;

    #[Required, Range(min: 1)]
    public int $height;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    public bool $loop;

    public IIIFImage $placeholder;

    #[Required, Length(min: 1)]
    public Sources $sources;

    #[Wire('type')]
    public const string TYPE = 'video';

    #[Required, Range(min: 1)]
    public int $width;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public ContentAssetFileArray $sourceData;
}

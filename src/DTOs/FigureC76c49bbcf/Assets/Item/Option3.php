<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\FigureC76c49bbcf\Assets\Item;

use \ElifeSDK\Collections\{
    AssetFile3b3beedc19Caption, FigureC76c49bbcfAssetsItemOption3SourceData, Strings, Video568143ef2fSources
};
use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Items(min: 1)]
    public AssetFile3b3beedc19Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public bool $autoplay;

    #[Required, Range(min: 1)]
    public int $height;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public bool $loop;

    public IIIFImage7d42962876 $placeholder;

    #[Required, Items(min: 1)]
    public Video568143ef2fSources $sources;

    #[Wire('type')]
    public const string TYPE = 'video';

    #[Required, Range(min: 1)]
    public int $width;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public FigureC76c49bbcfAssetsItemOption3SourceData $sourceData;
}

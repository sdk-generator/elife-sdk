<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Figure7fe0ae36c6\Assets\Item;

use \ElifeSDK\Collections\{
    AssetFile2d4fe0e030Caption, Figure7fe0ae36c6AssetsItemOption3SourceData, Strings, Video8d0d3f5c53Sources
};
use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Items(min: 1)]
    public AssetFile2d4fe0e030Caption $caption;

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
    public Video8d0d3f5c53Sources $sources;

    #[Wire('type')]
    public const string TYPE = 'video';

    #[Required, Range(min: 1)]
    public int $width;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public Figure7fe0ae36c6AssetsItemOption3SourceData $sourceData;
}

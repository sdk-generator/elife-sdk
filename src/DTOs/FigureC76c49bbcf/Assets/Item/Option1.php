<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\FigureC76c49bbcf\Assets\Item;

use \ElifeSDK\Collections\{AssetFile3b3beedc19Caption, FigureC76c49bbcfAssetsItemOption1SourceData};
use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Items(min: 1)]
    public AssetFile3b3beedc19Caption $caption;

    #[Length(min: 1)]
    public string $title;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public IIIFImage7d42962876 $image;

    public false $inline;

    #[Wire('type')]
    public const string TYPE = 'image';

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public FigureC76c49bbcfAssetsItemOption1SourceData $sourceData;
}

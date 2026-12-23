<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\FigureC76c49bbcf\Assets\Item;

use \ElifeSDK\Collections\{
    AssetFile3b3beedc19Caption, FigureC76c49bbcfAssetsItemOption2SourceData, Strings, TableCded99e71eFootnotes
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Items(min: 1)]
    public AssetFile3b3beedc19Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public TableCded99e71eFootnotes $footnotes;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public Strings $tables;

    #[Wire('type')]
    public const string TYPE = 'table';

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public FigureC76c49bbcfAssetsItemOption2SourceData $sourceData;
}

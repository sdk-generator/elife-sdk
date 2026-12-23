<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Figure7fe0ae36c6\Assets\Item;

use \ElifeSDK\Collections\{
    AssetFile2d4fe0e030Caption, Figure7fe0ae36c6AssetsItemOption2SourceData, Strings, Table0abd513baeFootnotes
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Items(min: 1)]
    public AssetFile2d4fe0e030Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public Table0abd513baeFootnotes $footnotes;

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

    public Figure7fe0ae36c6AssetsItemOption2SourceData $sourceData;
}

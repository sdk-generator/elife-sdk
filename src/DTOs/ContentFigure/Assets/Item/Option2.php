<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ContentFigure\Assets\Item;

use \ElifeSDK\Collections\{ContentAssetFileArray, FootnoteArray, Strings};
use \ElifeSDK\Collections\AssetFile\Caption;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public FootnoteArray $footnotes;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public Strings $tables;

    #[Wire('type')]
    public const string TYPE = 'table';

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $label;

    public ContentAssetFileArray $sourceData;
}

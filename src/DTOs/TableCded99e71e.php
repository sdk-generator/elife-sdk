<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{AssetFile3b3beedc19Caption, Strings, TableCded99e71eFootnotes};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TableCded99e71e extends DTO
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
}

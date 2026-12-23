<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{AssetFile2d4fe0e030Caption, Strings, Table0abd513baeFootnotes};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Table0abd513bae extends DTO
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
}

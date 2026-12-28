<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{PromotionalCollectionFootnoteArray, Strings};
use \ElifeSDK\Collections\PromotionalCollectionAssetFile\Caption;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionTable extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public PromotionalCollectionFootnoteArray $footnotes;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required]
    public Strings $tables;

    #[Wire('type')]
    public const string TYPE = 'table';
}

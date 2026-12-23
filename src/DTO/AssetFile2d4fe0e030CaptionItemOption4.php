<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\Type8;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AssetFile2d4fe0e030CaptionItemOption4 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public Strings $tables;

    public Type8 $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\Type8;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AssetFile3b3beedc19CaptionItemOption3 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public Strings $tables;

    public Type8 $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V4\Funding\Awards\Item\Recipients\Item;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Required, Length(min: 1)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'group';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V4\Funding\Awards\Item\Recipients\Item;

use \ElifeSDK\DTOs\Name;
use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'person';

    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;
}

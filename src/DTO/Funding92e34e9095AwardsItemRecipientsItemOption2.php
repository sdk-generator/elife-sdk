<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Funding92e34e9095AwardsItemRecipientsItemOption2 extends DTO
{
    #[Required, Length(min: 1)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'group';
}

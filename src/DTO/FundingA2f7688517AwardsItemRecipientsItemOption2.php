<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class FundingA2f7688517AwardsItemRecipientsItemOption2 extends DTO
{
    #[Required, Length(min: 1)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'group';
}

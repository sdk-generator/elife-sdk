<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\FundingA2f7688517Awards;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FundingA2f7688517 extends DTO
{
    public FundingA2f7688517Awards $awards;

    #[Required, Length(min: 1)]
    public string $statement;
}

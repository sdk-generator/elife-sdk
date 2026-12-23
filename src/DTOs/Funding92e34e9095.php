<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Funding92e34e9095Awards;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Funding92e34e9095 extends DTO
{
    public Funding92e34e9095Awards $awards;

    #[Required, Length(min: 1)]
    public string $statement;
}

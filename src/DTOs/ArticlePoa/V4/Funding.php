<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V4;

use \ElifeSDK\Collections\ArticlePoa\V4\Funding\Awards;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Funding extends DTO
{
    public Awards $awards;

    #[Required, Length(min: 1)]
    public string $statement;
}

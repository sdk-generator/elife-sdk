<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Enums\Id;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Type extends DTO
{
    #[Required]
    public Id $id;

    #[Required, Length(min: 1)]
    public string $label;
}

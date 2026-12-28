<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Enums\TypeId;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Type extends DTO
{
    #[Required]
    public TypeId $id;

    #[Required, Length(min: 1)]
    public string $label;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Name extends DTO
{
    #[Required, NullableField]
    public mixed $index;

    #[Required, Length(min: 1)]
    public string $preferred;
}

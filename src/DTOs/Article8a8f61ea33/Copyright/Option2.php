<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Article8a8f61ea33\Copyright;

use \ElifeSDK\Enums\Article8a8f61ea33\Copyright\Option2License;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Required, Length(min: 1)]
    public string $holder;

    #[Required]
    public Option2License $license;

    #[Required, Length(min: 1)]
    public string $statement;
}

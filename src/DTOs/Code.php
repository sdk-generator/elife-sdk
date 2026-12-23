<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Code extends DTO
{
    #[Required, Length(min: 1)]
    public string $code;

    public string $language;

    #[Wire('type')]
    public const string TYPE = 'code';
}

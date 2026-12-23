<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Button extends DTO
{
    #[Required]
    public string $text;

    #[Wire('type')]
    public const string TYPE = 'button';

    #[Required]
    public string $uri;
}

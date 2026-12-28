<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Paragraph extends DTO
{
    #[Required]
    public string $text;

    #[Wire('type')]
    public const string TYPE = 'paragraph';
}

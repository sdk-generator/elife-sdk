<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class MathML extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    public string $label;

    #[Required, Pattern('^<math>[\\s\\S]+</math>$')]
    public string $mathml;

    #[Wire('type')]
    public const string TYPE = 'mathml';
}

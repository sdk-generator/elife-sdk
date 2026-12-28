<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ParagraphArray;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Quote extends DTO
{
    public string $cite;

    #[Required, Length(min: 1)]
    public ParagraphArray $text;

    #[Wire('type')]
    public const string TYPE = 'quote';
}

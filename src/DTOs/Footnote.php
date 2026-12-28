<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Footnote\Text;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Footnote extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $label;

    #[Required, Length(min: 1)]
    public Text $text;
}

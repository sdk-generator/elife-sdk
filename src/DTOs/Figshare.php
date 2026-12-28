<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Figshare extends DTO
{
    #[Required, Range(min: 1)]
    public int $height;

    #[Required]
    public string $id;

    #[Required]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'figshare';

    #[Required, Range(min: 1)]
    public int $width;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class GoogleMap extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'google-map';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AnnotatedDocument extends DTO
{
    #[Required]
    public string $title;

    #[Required]
    public string $uri;
}

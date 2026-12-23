<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class File8493bb293b extends DTO
{
    #[Required, Pattern('^[A-Za-z0-9_. ()-]+\\.[a-z0-9]+$')]
    public string $filename;

    #[Required, Pattern('^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$')]
    public string $mediaType;

    #[Required]
    public string $uri;
}

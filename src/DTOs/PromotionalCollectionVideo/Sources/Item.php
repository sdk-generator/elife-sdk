<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionVideo\Sources;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Pattern('(?=^video/)(?:^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$)')]
    public string $mediaType;

    #[Required, Pattern('^https://')]
    public string $uri;
}

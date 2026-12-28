<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ItemsPodcastEpisodeSnippet\Sources;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Pattern('(?=^audio/)(?:^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$)')]
    public string $mediaType;

    #[Required, Pattern('^https://')]
    public string $uri;
}

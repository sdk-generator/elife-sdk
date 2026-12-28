<?php
declare(strict_types=1);

namespace ElifeSDK\Path\PodcastEpisodes;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByNumber extends UriParams
{
    #[Range(min: 1)]
    public int $number;
}

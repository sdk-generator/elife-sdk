<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\PodcastEpisodeSnippet;
use \TypedArray\TypedCollection;

final class PodcastEpisodeSnippetArray extends TypedCollection
{
    protected PodcastEpisodeSnippet $type;
}

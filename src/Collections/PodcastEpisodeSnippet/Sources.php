<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PodcastEpisodeSnippet;

use \ElifeSDK\DTOs\PodcastEpisodeSnippet\Sources\Item;
use \TypedArray\TypedCollection;

final class Sources extends TypedCollection
{
    protected Item $type;
}

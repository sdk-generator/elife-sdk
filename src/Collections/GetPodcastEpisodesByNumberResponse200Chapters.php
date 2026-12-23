<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Chapters\Item;
use \TypedArray\TypedCollection;

final class GetPodcastEpisodesByNumberResponse200Chapters extends TypedCollection
{
    protected Item $type;
}

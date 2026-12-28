<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PodcastEpisodes\ByNumber\Get\Response200;

use \ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Chapters\Item;
use \TypedArray\TypedCollection;

final class Chapters extends TypedCollection
{
    protected Item $type;
}

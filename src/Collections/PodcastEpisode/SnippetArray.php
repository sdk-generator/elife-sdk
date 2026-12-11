<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PodcastEpisode;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\PodcastEpisode\Snippet> */
final class SnippetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PodcastEpisode\Snippet::class;
}

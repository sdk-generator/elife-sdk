<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\PodcastEpisode\Snippet;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\PodcastEpisode\Snippet\SourcesDTO> */
final class SourcesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\PodcastEpisode\Snippet\SourcesDTO::class;
}

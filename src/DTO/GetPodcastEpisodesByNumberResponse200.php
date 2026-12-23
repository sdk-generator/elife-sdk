<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{GetPodcastEpisodesByNumberResponse200Chapters, PodcastEpisodeSnippetDe65200b08Sources};
use \SDKRuntime\Attributes\{Items, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class GetPodcastEpisodesByNumberResponse200 extends DTO
{
    #[Required]
    public GetPodcastEpisodesByNumberResponse200Image $image;

    public string $impactStatement;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Items(min: 1)]
    public PodcastEpisodeSnippetDe65200b08Sources $sources;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetPodcastEpisodesByNumberResponse200Chapters $chapters;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get;

use \ElifeSDK\Collections\PodcastEpisodeSnippet\Sources;
use \ElifeSDK\Collections\PodcastEpisodes\ByNumber\Get\Response200\Chapters;
use \ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public Sources $sources;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Length(min: 1)]
    public Chapters $chapters;
}

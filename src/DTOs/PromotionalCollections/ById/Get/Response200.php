<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollections\ById\Get;

use \ElifeSDK\Collections\{PersonSnippetArray, PodcastEpisodeSnippetArray, SubjectSnippetArray};
use \ElifeSDK\Collections\PromotionalCollections\ById\Get\Response200\{Content, RelatedContent, Summary};
use \ElifeSDK\DTOs\PromotionalCollections\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public SubjectSnippetArray $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Length(min: 1)]
    public Content $content;

    public PersonSnippetArray $editors;

    public PodcastEpisodeSnippetArray $podcastEpisodes;

    public RelatedContent $relatedContent;

    public Summary $summary;
}

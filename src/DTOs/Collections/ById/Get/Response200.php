<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Collections\ById\Get;

use \ElifeSDK\Collections\{ParagraphArray, PersonSnippetArray, PodcastEpisodeSnippetArray, SubjectSnippetArray};
use \ElifeSDK\Collections\Collections\ById\Get\Response200\{Content, RelatedContent};
use \ElifeSDK\DTOs\CollectionSnippet\SelectedCurator;
use \ElifeSDK\DTOs\Collections\ById\Get\Response200\Image;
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

    #[Required]
    public SelectedCurator $selectedCurator;

    public SubjectSnippetArray $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Length(min: 1)]
    public Content $content;

    #[Required, Length(min: 1)]
    public PersonSnippetArray $curators;

    public PodcastEpisodeSnippetArray $podcastEpisodes;

    public RelatedContent $relatedContent;

    public ParagraphArray $summary;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Collections\ById\Get;

use \ElifeSDK\Collections\{
    CollectionSnippetD1c6896e24Subjects, GetCollectionsByIdResponse200Content, GetCollectionsByIdResponse200Curators,
    GetCollectionsByIdResponse200PodcastEpisodes, GetCollectionsByIdResponse200RelatedContent,
    GetCollectionsByIdResponse200Summary
};
use \ElifeSDK\DTOs\CollectionSnippetD1c6896e24\SelectedCurator;
use \ElifeSDK\DTOs\Collections\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"content":{"uniqueItems":true},"podcastEpisodes":{"uniqueItems":true},"relatedContent":{"uniqueItems":true}}}')]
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

    public CollectionSnippetD1c6896e24Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetCollectionsByIdResponse200Content $content;

    #[Required, Items(min: 1)]
    public GetCollectionsByIdResponse200Curators $curators;

    public GetCollectionsByIdResponse200PodcastEpisodes $podcastEpisodes;

    public GetCollectionsByIdResponse200RelatedContent $relatedContent;

    public GetCollectionsByIdResponse200Summary $summary;
}

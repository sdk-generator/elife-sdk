<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollections\ById\Get;

use \ElifeSDK\Collections\{
    GetPromotionalCollectionsByIdResponse200Content, GetPromotionalCollectionsByIdResponse200Editors,
    GetPromotionalCollectionsByIdResponse200PodcastEpisodes, GetPromotionalCollectionsByIdResponse200RelatedContent,
    GetPromotionalCollectionsByIdResponse200Summary, PromotionalCollectionSnippet01d8eb1c1eSubjects
};
use \ElifeSDK\DTOs\PromotionalCollections\ById\Get\Response200\Image;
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

    public PromotionalCollectionSnippet01d8eb1c1eSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetPromotionalCollectionsByIdResponse200Content $content;

    public GetPromotionalCollectionsByIdResponse200Editors $editors;

    public GetPromotionalCollectionsByIdResponse200PodcastEpisodes $podcastEpisodes;

    public GetPromotionalCollectionsByIdResponse200RelatedContent $relatedContent;

    public GetPromotionalCollectionsByIdResponse200Summary $summary;
}

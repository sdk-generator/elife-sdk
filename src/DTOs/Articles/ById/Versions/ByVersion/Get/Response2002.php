<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get;

use \stdClass;
use \ElifeSDK\Collections\{
    Article71d9ebcbb4AdditionalFiles, Article71d9ebcbb4Authors, Article71d9ebcbb4Ethics, Article71d9ebcbb4Reviewers,
    ArticlePoASnippetDdae5e9a54Subjects, GetArticlesByIdVersionsByVersionResponse2002Acknowledgements,
    GetArticlesByIdVersionsByVersionResponse2002Appendices, GetArticlesByIdVersionsByVersionResponse2002Body,
    GetArticlesByIdVersionsByVersionResponse2002PublicReviews, GetArticlesByIdVersionsByVersionResponse2002References,
    Strings
};
use \ElifeSDK\DTOs\Funding92e34e9095;
use \ElifeSDK\DTOs\Article71d9ebcbb4\DataSets;
use \ElifeSDK\DTOs\ArticlePoASnippetDdae5e9a54\Image;
use \ElifeSDK\DTOs\ArticleVoRSnippet9da0b1b187\ElifeAssessment;
use \ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002\{
    AbstractModel, AuthorResponse, DecisionLetter, Digest, EditorEvaluation, RecommendationsForAuthors
};
use \ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get\{Response2002Stage, Response2002Status, Response2002Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}},{"anyOf":[{"dependentRequired":{"authorResponse":["decisionLetter"]}},{"dependentRequired":{"authorResponse":["editorEvaluation"]}},{"dependentRequired":{"authorResponse":["elifeAssessment"]}},{"dependentRequired":{"authorResponse":["publicReviews"]}},{"dependentRequired":{"authorResponse":["recommendationsForAuthors"]}}]}]}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true},"curationLabels":{"uniqueItems":true},"body":{"allOf":[{"items":{"required":["id"]}}]}}}')]
final class Response2002 extends DTO
{
    #[Length(min: 1)]
    public string $authorLine;

    #[Required, Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $elocationId;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public Strings $researchOrganisms;

    #[Required]
    public Response2002Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public Response2002Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ElifeAssessment $elifeAssessment;

    public Strings $curationLabels;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doiVersion;

    public string $figuresPdf;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $reviewedDate;

    public Response2002Status $status;

    public AbstractModel $abstract;

    public Article71d9ebcbb4AdditionalFiles $additionalFiles;

    #[Items(min: 1)]
    public Article71d9ebcbb4Authors $authors;

    #[Required]
    public stdClass $copyright;

    public DataSets $dataSets;

    #[Items(min: 1)]
    public Article71d9ebcbb4Ethics $ethics;

    public Funding92e34e9095 $funding;

    #[Range(min: 1)]
    public int $issue;

    public Article71d9ebcbb4Reviewers $reviewers;

    public string $xml;

    #[Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002Acknowledgements $acknowledgements;

    public GetArticlesByIdVersionsByVersionResponse2002Appendices $appendices;

    public AuthorResponse $authorResponse;

    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002Body $body;

    public DecisionLetter $decisionLetter;

    public Digest $digest;

    public EditorEvaluation $editorEvaluation;

    public Strings $keywords;

    #[Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002PublicReviews $publicReviews;

    public RecommendationsForAuthors $recommendationsForAuthors;

    public GetArticlesByIdVersionsByVersionResponse2002References $references;
}

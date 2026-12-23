<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \stdClass;
use \ElifeSDK\Collections\{
    Article71d9ebcbb4AdditionalFiles, Article71d9ebcbb4Authors, Article71d9ebcbb4Ethics, Article71d9ebcbb4Reviewers,
    ArticlePoASnippetDdae5e9a54Subjects, GetArticlesByIdVersionsByVersionResponse2002Acknowledgements,
    GetArticlesByIdVersionsByVersionResponse2002Appendices, GetArticlesByIdVersionsByVersionResponse2002Body,
    GetArticlesByIdVersionsByVersionResponse2002PublicReviews, GetArticlesByIdVersionsByVersionResponse2002References,
    Strings
};
use \ElifeSDK\Enums\{Stage, Status2, Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}},{"anyOf":[{"dependentRequired":{"authorResponse":["decisionLetter"]}},{"dependentRequired":{"authorResponse":["editorEvaluation"]}},{"dependentRequired":{"authorResponse":["elifeAssessment"]}},{"dependentRequired":{"authorResponse":["publicReviews"]}},{"dependentRequired":{"authorResponse":["recommendationsForAuthors"]}}]}]}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true},"curationLabels":{"uniqueItems":true},"body":{"allOf":[{"items":{"required":["id"]}}]}}}')]
final class GetArticlesByIdVersionsByVersionResponse2002 extends DTO
{
    #[Length(min: 1)]
    public string $authorLine;

    #[Required, Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $elocationId;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public ArticlePoASnippetDdae5e9a54Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public Strings $researchOrganisms;

    #[Required]
    public Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ArticleVoRSnippet9da0b1b187ElifeAssessment $elifeAssessment;

    public Strings $curationLabels;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doiVersion;

    public string $figuresPdf;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $reviewedDate;

    public Status2 $status;

    public GetArticlesByIdVersionsByVersionResponse2002Abstract $abstract;

    public Article71d9ebcbb4AdditionalFiles $additionalFiles;

    #[Items(min: 1)]
    public Article71d9ebcbb4Authors $authors;

    #[Required]
    public stdClass $copyright;

    public Article71d9ebcbb4DataSets $dataSets;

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

    public GetArticlesByIdVersionsByVersionResponse2002AuthorResponse $authorResponse;

    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002Body $body;

    public GetArticlesByIdVersionsByVersionResponse2002DecisionLetter $decisionLetter;

    public GetArticlesByIdVersionsByVersionResponse2002Digest $digest;

    public GetArticlesByIdVersionsByVersionResponse2002EditorEvaluation $editorEvaluation;

    public Strings $keywords;

    #[Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002PublicReviews $publicReviews;

    public GetArticlesByIdVersionsByVersionResponse2002RecommendationsForAuthors $recommendationsForAuthors;

    public GetArticlesByIdVersionsByVersionResponse2002References $references;
}

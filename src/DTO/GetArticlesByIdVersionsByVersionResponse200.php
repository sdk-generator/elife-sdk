<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \stdClass;
use \ElifeSDK\Collections\{
    Article0dff907a21AdditionalFiles, Article0dff907a21Authors, Article0dff907a21Ethics, Article0dff907a21Reviewers,
    ArticlePoASnippetC85b0e7913Subjects, Strings
};
use \ElifeSDK\Enums\{Stage, Status, Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class GetArticlesByIdVersionsByVersionResponse200 extends DTO
{
    #[Length(min: 1)]
    public string $authorLine;

    #[Required, Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Length(min: 1)]
    public string $elocationId;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public ArticlePoASnippetC85b0e7913Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public Strings $researchOrganisms;

    #[Required]
    public Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetC85b0e7913Subjects $subjects;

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

    public AbstractModel $abstract;

    public Article0dff907a21AdditionalFiles $additionalFiles;

    #[Items(min: 1)]
    public Article0dff907a21Authors $authors;

    #[Required]
    public stdClass $copyright;

    public Article0dff907a21DataSets $dataSets;

    #[Items(min: 1)]
    public Article0dff907a21Ethics $ethics;

    public Funding92e34e9095 $funding;

    #[Range(min: 1)]
    public int $issue;

    public Article0dff907a21Reviewers $reviewers;

    public string $xml;

    public Status $status;
}

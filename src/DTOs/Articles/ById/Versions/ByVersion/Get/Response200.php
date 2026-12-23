<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get;

use \stdClass;
use \ElifeSDK\Collections\{
    Article0dff907a21AdditionalFiles, Article0dff907a21Authors, Article0dff907a21Ethics, Article0dff907a21Reviewers,
    ArticlePoASnippetC85b0e7913Subjects, Strings
};
use \ElifeSDK\DTOs\{AbstractModel, Funding92e34e9095};
use \ElifeSDK\DTOs\Article0dff907a21\DataSets;
use \ElifeSDK\DTOs\ArticlePoASnippetC85b0e7913\Image;
use \ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get\{Response200Stage, Response200Status, Response200Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Response200 extends DTO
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
    public Response200Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetC85b0e7913Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public Response200Type $type;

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

    public DataSets $dataSets;

    #[Items(min: 1)]
    public Article0dff907a21Ethics $ethics;

    public Funding92e34e9095 $funding;

    #[Range(min: 1)]
    public int $issue;

    public Article0dff907a21Reviewers $reviewers;

    public string $xml;

    public Response200Status $status;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \stdClass;
use \ElifeSDK\Collections\{
    Article8a8f61ea33AdditionalFiles, Article8a8f61ea33Authors, Article8a8f61ea33Ethics, Article8a8f61ea33Reviewers,
    ArticlePoASnippetC85b0e7913Subjects, Strings
};
use \ElifeSDK\Enums\{Stage, Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Article8a8f61ea33 extends DTO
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

    public Article8a8f61ea33AdditionalFiles $additionalFiles;

    #[Items(min: 1)]
    public Article8a8f61ea33Authors $authors;

    #[Required]
    public stdClass $copyright;

    public Article8a8f61ea33DataSets $dataSets;

    #[Items(min: 1)]
    public Article8a8f61ea33Ethics $ethics;

    public FundingA2f7688517 $funding;

    #[Range(min: 1)]
    public int $issue;

    public Article8a8f61ea33Reviewers $reviewers;

    public string $xml;
}

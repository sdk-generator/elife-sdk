<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \stdClass;
use \ElifeSDK\Collections\{
    Article71d9ebcbb4AdditionalFiles, Article71d9ebcbb4Authors, Article71d9ebcbb4Ethics, Article71d9ebcbb4Reviewers,
    ArticlePoASnippetDdae5e9a54Subjects, Strings
};
use \ElifeSDK\DTOs\Article71d9ebcbb4\DataSets;
use \ElifeSDK\DTOs\ArticlePoASnippetDdae5e9a54\Image;
use \ElifeSDK\Enums\{Article71d9ebcbb4Stage, Article71d9ebcbb4Type};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Article71d9ebcbb4 extends DTO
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
    public Article71d9ebcbb4Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public Article71d9ebcbb4Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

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
}

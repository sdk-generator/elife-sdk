<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \stdClass;
use \ElifeSDK\Collections\{
    ArticleCe6c59ab0eAdditionalFiles, ArticleCe6c59ab0eAuthors, ArticleCe6c59ab0eEthics, ArticleCe6c59ab0eReviewers,
    ArticlePoASnippetDdae5e9a54Subjects, Strings
};
use \ElifeSDK\DTOs\ArticleCe6c59ab0e\DataSets;
use \ElifeSDK\DTOs\ArticlePoASnippetDdae5e9a54\Image;
use \ElifeSDK\Enums\{ArticleCe6c59ab0eStage, ArticleCe6c59ab0eType};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}],"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ArticleCe6c59ab0e extends DTO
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
    public ArticleCe6c59ab0eStage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public ArticleCe6c59ab0eType $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public AbstractModel $abstract;

    public ArticleCe6c59ab0eAdditionalFiles $additionalFiles;

    #[Items(min: 1)]
    public ArticleCe6c59ab0eAuthors $authors;

    #[Required]
    public stdClass $copyright;

    public DataSets $dataSets;

    #[Items(min: 1)]
    public ArticleCe6c59ab0eEthics $ethics;

    public FundingA2f7688517 $funding;

    #[Range(min: 1)]
    public int $issue;

    public ArticleCe6c59ab0eReviewers $reviewers;

    public string $xml;
}

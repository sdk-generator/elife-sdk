<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ArticlePoASnippetDdae5e9a54Subjects, Strings};
use \ElifeSDK\DTOs\ArticlePoASnippetDdae5e9a54\Image;
use \ElifeSDK\Enums\{ArticleSnippet3019591df1Stage, ArticleSnippet3019591df1Type};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ArticleSnippet3019591df1 extends DTO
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
    public ArticleSnippet3019591df1Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public ArticleSnippet3019591df1Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;
}

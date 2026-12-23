<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ArticlePoASnippet88a276e794Subjects, Strings};
use \ElifeSDK\DTOs\ArticlePoASnippet88a276e794\Image;
use \ElifeSDK\Enums\{
    ArticlePoASnippet88a276e794Stage, ArticlePoASnippet88a276e794Status, ArticlePoASnippet88a276e794Type
};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ArticlePoASnippet88a276e794 extends DTO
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
    public ArticlePoASnippet88a276e794Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippet88a276e794Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public ArticlePoASnippet88a276e794Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ArticlePoASnippet88a276e794Status $status;
}

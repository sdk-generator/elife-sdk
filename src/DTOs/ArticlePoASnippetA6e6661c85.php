<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ArticlePoASnippetA6e6661c85Subjects, Strings};
use \ElifeSDK\DTOs\ArticlePoASnippetA6e6661c85\Image;
use \ElifeSDK\Enums\{
    ArticlePoASnippetA6e6661c85Stage, ArticlePoASnippetA6e6661c85Status, ArticlePoASnippetA6e6661c85Type
};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ArticlePoASnippetA6e6661c85 extends DTO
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
    public ArticlePoASnippetA6e6661c85Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetA6e6661c85Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public ArticlePoASnippetA6e6661c85Type $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ArticlePoASnippetA6e6661c85Status $status;
}

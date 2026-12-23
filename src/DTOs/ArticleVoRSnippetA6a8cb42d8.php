<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ArticlePoASnippetA6e6661c85Subjects, Strings};
use \ElifeSDK\DTOs\ArticlePoASnippetA6e6661c85\Image;
use \ElifeSDK\DTOs\ArticleVoRSnippetA6a8cb42d8\ElifeAssessment;
use \ElifeSDK\Enums\{
    ArticleVoRSnippetA6a8cb42d8Stage, ArticleVoRSnippetA6a8cb42d8Status, ArticleVoRSnippetA6a8cb42d8Type
};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true},"curationLabels":{"uniqueItems":true}}}')]
final class ArticleVoRSnippetA6a8cb42d8 extends DTO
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
    public ArticleVoRSnippetA6a8cb42d8Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetA6e6661c85Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public ArticleVoRSnippetA6a8cb42d8Type $type;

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

    public ArticleVoRSnippetA6a8cb42d8Status $status;
}

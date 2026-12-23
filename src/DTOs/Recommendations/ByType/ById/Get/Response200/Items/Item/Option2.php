<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\Collections\{ArticlePoASnippetDdae5e9a54Subjects, Strings};
use \ElifeSDK\DTOs\AbstractModel;
use \ElifeSDK\DTOs\ArticlePoASnippetDdae5e9a54\Image;
use \ElifeSDK\DTOs\ArticleVoRSnippet24938433c8\ElifeAssessment;
use \ElifeSDK\Enums\Recommendations\ByType\ById\Get\Response200\Items\Item\{Option2Stage, Option2Status, Option2Type};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"researchOrganisms":{"uniqueItems":true},"subjects":{"uniqueItems":true},"curationLabels":{"uniqueItems":true}}}')]
final class Option2 extends DTO
{
    #[Required, Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Length(min: 1)]
    public string $authorLine;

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
    public Option2Stage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ArticlePoASnippetDdae5e9a54Subjects $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public Option2Type $type;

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

    public Option2Status $status;

    public AbstractModel $abstract;
}

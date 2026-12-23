<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Related\Get\Response200\Item;

use \ElifeSDK\Collections\{ReviewedPreprintSnippet06471a7bebSubjects, Strings};
use \ElifeSDK\DTOs\ArticleVoRSnippet24938433c8\ElifeAssessment;
use \ElifeSDK\DTOs\ReviewedPreprintSnippet06471a7beb\Image;
use \ElifeSDK\Enums\Articles\ById\Related\Get\Response200\Item\{Option3Stage, Option3Status, Option3Type};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"curationLabels":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Option3 extends DTO
{
    public Option3Type $type;

    public ElifeAssessment $elifeAssessment;

    #[Length(min: 1)]
    public string $authorLine;

    public Strings $curationLabels;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Length(min: 1)]
    public string $elocationId;

    #[Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $reviewedDate;

    public Option3Stage $stage;

    public Option3Status $status;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ReviewedPreprintSnippet06471a7bebSubjects $subjects;

    #[Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Range(min: 1)]
    public int $volume;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ReviewedPreprints\ById\Get;

use \ElifeSDK\Collections\{ReviewedPreprintSnippet243d641920Subjects, Strings};
use \ElifeSDK\DTOs\ArticleVoRSnippet24938433c8\ElifeAssessment;
use \ElifeSDK\DTOs\ReviewedPreprintSnippet243d641920\Image;
use \ElifeSDK\Enums\ReviewedPreprints\ById\Get\{Response200Stage, Response200Status};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"curationLabels":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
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

    public Response200Stage $stage;

    public Response200Status $status;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ReviewedPreprintSnippet243d641920Subjects $subjects;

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

    #[Length(min: 1)]
    public string $indexContent;
}

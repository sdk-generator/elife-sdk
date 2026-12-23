<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ReviewedPreprintSnippet386adf3971Subjects, Strings};
use \ElifeSDK\DTOs\ArticleVoRSnippet24938433c8\ElifeAssessment;
use \ElifeSDK\DTOs\ReviewedPreprintSnippet386adf3971\Image;
use \ElifeSDK\Enums\{ReviewedPreprintSnippet386adf3971Stage, ReviewedPreprintSnippet386adf3971Status};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"curationLabels":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ReviewedPreprintSnippet386adf3971 extends DTO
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

    public ReviewedPreprintSnippet386adf3971Stage $stage;

    public ReviewedPreprintSnippet386adf3971Status $status;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ReviewedPreprintSnippet386adf3971Subjects $subjects;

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

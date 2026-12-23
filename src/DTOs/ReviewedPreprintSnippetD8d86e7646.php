<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ReviewedPreprintSnippetD8d86e7646Subjects, Strings};
use \ElifeSDK\DTOs\ArticleVoRSnippetA6a8cb42d8\ElifeAssessment;
use \ElifeSDK\DTOs\ReviewedPreprintSnippetD8d86e7646\Image;
use \ElifeSDK\Enums\{ReviewedPreprintSnippetD8d86e7646Stage, ReviewedPreprintSnippetD8d86e7646Status};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"curationLabels":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class ReviewedPreprintSnippetD8d86e7646 extends DTO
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

    public ReviewedPreprintSnippetD8d86e7646Stage $stage;

    public ReviewedPreprintSnippetD8d86e7646Status $status;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public ReviewedPreprintSnippetD8d86e7646Subjects $subjects;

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

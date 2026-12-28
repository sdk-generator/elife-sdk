<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Related\Get\Response200\Item;

use \ElifeSDK\Collections\{Strings, SubjectSnippetArray};
use \ElifeSDK\DTOs\ArticleRelated\V2\ReviewedPreprintSnippet\Image;
use \ElifeSDK\DTOs\HasElifeAssessment\ElifeAssessment;
use \ElifeSDK\Enums\DigestSnippetStage;
use \ElifeSDK\Enums\ArticleRelated\V2\ReviewedPreprintSnippetStatus;
use \ElifeSDK\Enums\Articles\ById\Related\Get\Response200\Item\Option3Type;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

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

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

    public string $pdf;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $reviewedDate;

    #[Required]
    public DigestSnippetStage $stage;

    #[Required]
    public ReviewedPreprintSnippetStatus $status;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public SubjectSnippetArray $subjects;

    #[Required, Length(min: 1)]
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

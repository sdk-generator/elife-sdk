<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollection\V2\Content;

use \ElifeSDK\Collections\{Strings, SubjectSnippetArray};
use \ElifeSDK\DTOs\PromotionalCollectionArticleVoRSnippet\ElifeAssessment;
use \ElifeSDK\DTOs\PromotionalCollection\V2\ReviewedPreprintSnippet\Image;
use \ElifeSDK\Enums\DigestSnippetStage;
use \ElifeSDK\Enums\ArticleRelated\V2\ReviewedPreprintSnippetStatus;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option7 extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'reviewed-preprint';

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

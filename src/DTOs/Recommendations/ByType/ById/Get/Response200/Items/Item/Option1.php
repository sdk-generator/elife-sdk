<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\Collections\{Strings, SubjectSnippetArray};
use \ElifeSDK\DTOs\AbstractModel;
use \ElifeSDK\DTOs\ArticleHistory\V1\Versions\ArticlePoASnippet\Image;
use \ElifeSDK\Enums\{DigestSnippetStage, PromotionalCollectionArticleVoRSnippetType};
use \ElifeSDK\Enums\ArticleHistory\V1\Versions\ArticlePoASnippetStatus;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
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
    public DigestSnippetStage $stage;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $statusDate;

    public SubjectSnippetArray $subjects;

    #[Required, Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $titlePrefix;

    #[Required]
    public PromotionalCollectionArticleVoRSnippetType $type;

    #[Required, Range(min: 1)]
    public int $version;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $versionDate;

    #[Required, Range(min: 1)]
    public int $volume;

    public ArticlePoASnippetStatus $status;

    public AbstractModel $abstract;
}

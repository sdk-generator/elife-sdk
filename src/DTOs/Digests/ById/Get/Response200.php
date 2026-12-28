<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Digests\ById\Get;

use \ElifeSDK\Collections\SubjectSnippetArray;
use \ElifeSDK\Collections\Digests\ById\Get\Response200\{Content, RelatedContent};
use \ElifeSDK\DTOs\DigestSnippet\Image;
use \ElifeSDK\Enums\DigestSnippetStage;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public DigestSnippetStage $stage;

    public SubjectSnippetArray $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Length(min: 1)]
    public Content $content;

    #[Required, Length(min: 1)]
    public RelatedContent $relatedContent;
}

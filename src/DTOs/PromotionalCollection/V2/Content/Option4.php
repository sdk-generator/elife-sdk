<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollection\V2\Content;

use \ElifeSDK\Collections\SubjectSnippetArray;
use \ElifeSDK\DTOs\DigestSnippet\Image;
use \ElifeSDK\Enums\DigestSnippetStage;
use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'digest';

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
}

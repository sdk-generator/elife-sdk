<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Content5360d0b916;

use \ElifeSDK\Collections\DigestSnippetC2a7584977Subjects;
use \ElifeSDK\DTOs\DigestSnippetC2a7584977\Image;
use \ElifeSDK\Enums\Content5360d0b916\{Option4Stage, Option4Type};
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class Option4 extends DTO
{
    public Option4Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public Option4Stage $stage;

    public DigestSnippetC2a7584977Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

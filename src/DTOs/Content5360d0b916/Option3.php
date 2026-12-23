<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Content5360d0b916;

use \ElifeSDK\Collections\BlogArticleSnippet94f56f8d5bSubjects;
use \ElifeSDK\Enums\Content5360d0b916\Option3Type;
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class Option3 extends DTO
{
    public Option3Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public BlogArticleSnippet94f56f8d5bSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Search\Get\Response200\Items\Item;

use \ElifeSDK\Collections\BlogArticleSnippetB8cc584b1fSubjects;
use \ElifeSDK\Enums\Search\Get\Response200\Items\Item\Option4Type;
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class Option4 extends DTO
{
    public Option4Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public BlogArticleSnippetB8cc584b1fSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

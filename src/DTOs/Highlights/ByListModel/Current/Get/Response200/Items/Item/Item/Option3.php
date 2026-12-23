<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Collections\BlogArticleSnippetB8cc584b1fSubjects;
use \ElifeSDK\Enums\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item\Option3Type;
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

    public BlogArticleSnippetB8cc584b1fSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

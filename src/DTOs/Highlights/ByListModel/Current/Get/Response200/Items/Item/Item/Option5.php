<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Collections\DigestSnippetC878387b7bSubjects;
use \ElifeSDK\DTOs\DigestSnippetC878387b7b\Image;
use \ElifeSDK\Enums\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item\{Option5Stage, Option5Type};
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class Option5 extends DTO
{
    public Option5Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public Option5Stage $stage;

    public DigestSnippetC878387b7bSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

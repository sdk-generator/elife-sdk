<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Annotations\Get\Response200\Items;

use \ElifeSDK\Collections\{GetAnnotationsResponse200ItemsItemContent, Strings};
use \ElifeSDK\DTOs\AnnotatedDocument;
use \ElifeSDK\Enums\Annotations\Get\Response200\Items\ItemAccess;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"anyOf":[{"required":["highlight"]},{"required":["content"]}]}]}')]
final class Item extends DTO
{
    #[Required]
    public ItemAccess $access;

    public Strings $ancestors;

    #[Items(min: 1)]
    public GetAnnotationsResponse200ItemsItemContent $content;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $created;

    #[Required]
    public AnnotatedDocument $document;

    public string $highlight;

    #[Required]
    public string $id;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

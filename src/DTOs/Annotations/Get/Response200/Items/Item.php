<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Annotations\Get\Response200\Items;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Collections\Annotations\Get\Response200\Items\Item\Content;
use \ElifeSDK\DTOs\AnnotatedDocument;
use \ElifeSDK\Enums\AccessLevel;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public AccessLevel $access;

    public Strings $ancestors;

    #[Length(min: 1)]
    public Content $content;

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

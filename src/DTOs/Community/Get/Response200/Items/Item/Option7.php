<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Community\Get\Response200\Items\Item;

use \ElifeSDK\DTOs\LabsPostSnippetBa25734e99\Image;
use \ElifeSDK\Enums\Community\Get\Response200\Items\Item\Option7Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option7 extends DTO
{
    public Option7Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

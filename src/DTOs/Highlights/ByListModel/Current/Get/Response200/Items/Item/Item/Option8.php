<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\DTOs\LabsPostSnippetBa25734e99\Image;
use \ElifeSDK\Enums\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item\Option8Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option8 extends DTO
{
    public Option8Type $type;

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

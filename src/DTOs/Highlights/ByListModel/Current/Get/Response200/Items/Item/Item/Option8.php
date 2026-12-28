<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\DTOs\ItemsLabsPostSnippet\Image;
use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option8 extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'labs-post';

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

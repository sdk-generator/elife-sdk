<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items;

use \stdClass;
use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public IIIFImage $image;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Required]
    public stdClass $item;

    #[Required]
    public string $title;
}

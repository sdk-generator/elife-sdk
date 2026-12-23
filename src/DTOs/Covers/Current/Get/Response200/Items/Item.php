<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Covers\Current\Get\Response200\Items;

use \stdClass;
use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public IIIFImage7d42962876 $image;

    public string $impactStatement;

    #[Required]
    public stdClass $item;

    #[Required, Length(min: 1)]
    public string $title;
}

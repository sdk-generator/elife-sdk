<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Bioprotocol\Article\ById\Get;

use \ElifeSDK\Collections\Bioprotocol\Article\ById\Get\Response200\Items;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

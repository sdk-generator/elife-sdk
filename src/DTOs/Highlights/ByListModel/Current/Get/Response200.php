<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get;

use \ElifeSDK\Collections\GetHighlightsByListCurrentResponse200Items;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public GetHighlightsByListCurrentResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

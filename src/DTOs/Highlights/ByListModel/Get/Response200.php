<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Get;

use \ElifeSDK\Collections\GetHighlightsByListResponse200Items;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public GetHighlightsByListResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

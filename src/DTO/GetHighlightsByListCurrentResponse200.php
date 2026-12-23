<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetHighlightsByListCurrentResponse200Items;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class GetHighlightsByListCurrentResponse200 extends DTO
{
    #[Required]
    public GetHighlightsByListCurrentResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

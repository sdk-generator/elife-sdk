<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Events\Get;

use \ElifeSDK\Collections\EventSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public EventSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

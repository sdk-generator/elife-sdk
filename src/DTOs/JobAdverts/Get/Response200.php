<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\JobAdverts\Get;

use \ElifeSDK\Collections\JobAdvertSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public JobAdvertSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

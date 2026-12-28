<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\LabsPosts\Get;

use \ElifeSDK\Collections\LabsPostSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public LabsPostSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

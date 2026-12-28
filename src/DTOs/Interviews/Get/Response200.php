<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\Get;

use \ElifeSDK\Collections\InterviewSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public InterviewSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

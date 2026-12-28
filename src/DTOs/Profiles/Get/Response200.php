<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Profiles\Get;

use \ElifeSDK\Collections\ProfileSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public ProfileSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

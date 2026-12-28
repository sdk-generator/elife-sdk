<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ReviewedPreprints\Get;

use \ElifeSDK\Collections\ReviewedPreprintList\V1\Items\ReviewedPreprintSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public ReviewedPreprintSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

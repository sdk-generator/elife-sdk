<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\Enums\Type6;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Option5 extends DTO
{
    public Type6 $type;

    #[Required, Length(min: 1)]
    public string $articleTitle;

    #[Required, Length(min: 1)]
    public string $authorLine;

    #[Required, Length(min: 1)]
    public string $journal;

    #[Required]
    public string $uri;
}

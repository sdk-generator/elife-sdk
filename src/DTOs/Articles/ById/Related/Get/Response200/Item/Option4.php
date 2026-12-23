<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Related\Get\Response200\Item;

use \ElifeSDK\Enums\Type6;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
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

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Bioprotocol\Article\ById\Get\Response200\Items;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $sectionId;

    #[Required]
    public bool $status;

    #[Required]
    public string $title;

    #[Required, Pattern('^https://')]
    public string $uri;
}

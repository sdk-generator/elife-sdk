<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollections\ById\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Response404 extends DTO
{
    public string $detail;

    #[Required]
    public string $title;

    public string $type;
}

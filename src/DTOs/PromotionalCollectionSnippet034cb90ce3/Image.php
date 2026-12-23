<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionSnippet034cb90ce3;

use \ElifeSDK\DTOs\IIIFImage00be8b1611;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage00be8b1611 $thumbnail;
}

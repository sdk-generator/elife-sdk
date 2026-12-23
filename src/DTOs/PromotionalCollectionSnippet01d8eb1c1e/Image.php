<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollectionSnippet01d8eb1c1e;

use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage7d42962876 $thumbnail;
}

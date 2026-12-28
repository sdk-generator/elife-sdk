<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ItemsCollectionSnippet;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage $thumbnail;
}

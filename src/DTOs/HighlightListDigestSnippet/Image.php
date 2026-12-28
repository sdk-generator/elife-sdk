<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\HighlightListDigestSnippet;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public IIIFImage $social;

    #[Required]
    public IIIFImage $thumbnail;
}

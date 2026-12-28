<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollection\V2\ReviewedPreprintSnippet;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public IIIFImage $social;

    public IIIFImage $thumbnail;
}

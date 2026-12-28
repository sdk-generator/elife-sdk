<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PromotionalCollections\ById\Get\Response200;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage $thumbnail;

    #[Required]
    public IIIFImage $banner;

    public IIIFImage $social;
}

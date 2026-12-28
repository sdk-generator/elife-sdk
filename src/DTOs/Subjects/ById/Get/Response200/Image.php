<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Subjects\ById\Get\Response200;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage $banner;

    #[Required]
    public IIIFImage $thumbnail;
}

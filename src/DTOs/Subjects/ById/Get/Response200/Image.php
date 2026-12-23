<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Subjects\ById\Get\Response200;

use \ElifeSDK\DTOs\IIIFImage00be8b1611;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage00be8b1611 $banner;

    #[Required]
    public IIIFImage00be8b1611 $thumbnail;
}

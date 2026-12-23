<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\DigestSnippet5be283100a;

use \ElifeSDK\DTOs\IIIFImage00be8b1611;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public IIIFImage00be8b1611 $social;

    #[Required]
    public IIIFImage00be8b1611 $thumbnail;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\DigestSnippetC2a7584977;

use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public IIIFImage7d42962876 $social;

    #[Required]
    public IIIFImage7d42962876 $thumbnail;
}

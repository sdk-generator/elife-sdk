<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodeSnippet;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    #[Required]
    public IIIFImage $thumbnail;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\InterviewSnippet;

use \ElifeSDK\DTOs\IIIFImage;
use \SDKRuntime\Models\DTO;

final class Image extends DTO
{
    public IIIFImage $thumbnail;
}

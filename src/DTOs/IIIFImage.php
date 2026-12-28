<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\DTOs\IIIFImage\Size;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class IIIFImage extends DTO
{
    public Strings $attribution;

    #[Required]
    public string $alt;

    public FocalPoint $focalPoint;

    #[Required]
    public Size $size;

    #[Required]
    public File $source;

    #[Required, Pattern('^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$')]
    public string $uri;
}

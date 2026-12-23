<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\DTOs\IIIFImage00be8b1611\Size;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class IIIFImage00be8b1611 extends DTO
{
    public Strings $attribution;

    #[Required]
    public string $alt;

    public FocalPoint $focalPoint;

    #[Required]
    public Size $size;

    #[Required]
    public File8493bb293b $source;

    #[Required, Pattern('^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$')]
    public string $uri;
}

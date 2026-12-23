<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\DTOs\IIIFImage7d42962876\Size;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class IIIFImage7d42962876 extends DTO
{
    public Strings $attribution;

    #[Required]
    public string $alt;

    public FocalPoint $focalPoint;

    #[Required]
    public Size $size;

    #[Required]
    public FileD43fd898e4 $source;

    #[Required, Pattern('^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$')]
    public string $uri;
}

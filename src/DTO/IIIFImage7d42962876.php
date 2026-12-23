<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class IIIFImage7d42962876 extends DTO
{
    public Strings $attribution;

    #[Required]
    public string $alt;

    public FocalPoint $focalPoint;

    #[Required]
    public IIIFImage7d42962876Size $size;

    #[Required]
    public FileD43fd898e4 $source;

    #[Required, Pattern('^https://[^/]+(?:/[^?#\\[\\]@]+)?/[^/?#\\[\\]@]+$')]
    public string $uri;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetHighlightsByListCurrentResponse200ItemsItem extends DTO
{
    public IIIFImage7d42962876 $image;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Required]
    public stdClass $item;

    #[Required]
    public string $title;
}

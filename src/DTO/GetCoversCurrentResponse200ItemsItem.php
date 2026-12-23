<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetCoversCurrentResponse200ItemsItem extends DTO
{
    #[Required]
    public IIIFImage7d42962876 $image;

    public string $impactStatement;

    #[Required]
    public stdClass $item;

    #[Required, Length(min: 1)]
    public string $title;
}

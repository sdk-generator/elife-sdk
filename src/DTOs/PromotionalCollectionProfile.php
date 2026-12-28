<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionProfile\Content;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionProfile extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Required]
    public IIIFImage $image;

    #[Wire('type')]
    public const string TYPE = 'profile';
}

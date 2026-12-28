<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionExcerpt\Content;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionExcerpt extends DTO
{
    public string $cite;

    #[Required, Length(min: 1)]
    public Content $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

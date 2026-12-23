<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\QuoteAd5fa7e3bfText;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class QuoteAd5fa7e3bf extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public QuoteAd5fa7e3bfText $text;

    #[Wire('type')]
    public const string TYPE = 'quote';
}

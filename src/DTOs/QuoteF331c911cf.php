<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\QuoteF331c911cfText;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class QuoteF331c911cf extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public QuoteF331c911cfText $text;

    #[Wire('type')]
    public const string TYPE = 'quote';
}

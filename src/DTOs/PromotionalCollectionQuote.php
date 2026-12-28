<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionQuote\Text;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionQuote extends DTO
{
    public string $cite;

    #[Required, Length(min: 1)]
    public Text $text;

    #[Wire('type')]
    public const string TYPE = 'quote';
}

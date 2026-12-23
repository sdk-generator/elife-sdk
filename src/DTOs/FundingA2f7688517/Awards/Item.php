<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\FundingA2f7688517\Awards;

use \ElifeSDK\Collections\FundingA2f7688517AwardsItemRecipients;
use \ElifeSDK\DTOs\FundingA2f7688517\Awards\Item\Source;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Length(min: 1)]
    public string $awardId;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Items(min: 1)]
    public FundingA2f7688517AwardsItemRecipients $recipients;

    #[Required]
    public Source $source;
}

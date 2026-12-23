<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\FundingA2f7688517AwardsItemRecipients;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class FundingA2f7688517AwardsItem extends DTO
{
    #[Length(min: 1)]
    public string $awardId;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Items(min: 1)]
    public FundingA2f7688517AwardsItemRecipients $recipients;

    #[Required]
    public FundingA2f7688517AwardsItemSource $source;
}

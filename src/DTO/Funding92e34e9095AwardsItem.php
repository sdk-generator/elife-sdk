<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\Funding92e34e9095AwardsItemRecipients;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Funding92e34e9095AwardsItem extends DTO
{
    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $awardDoi;

    #[Length(min: 1)]
    public string $awardId;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Items(min: 1)]
    public Funding92e34e9095AwardsItemRecipients $recipients;

    #[Required]
    public Funding92e34e9095AwardsItemSource $source;
}

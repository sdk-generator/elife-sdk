<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding92e34e9095\Awards;

use \ElifeSDK\Collections\Funding92e34e9095AwardsItemRecipients;
use \ElifeSDK\DTOs\Funding92e34e9095\Awards\Item\Source;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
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
    public Source $source;
}

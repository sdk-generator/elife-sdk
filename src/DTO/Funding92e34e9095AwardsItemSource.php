<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Funding92e34e9095AwardsItemSource extends DTO
{
    public Address $address;

    #[Required, Items(min: 1)]
    public Strings $name;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $funderId;
}

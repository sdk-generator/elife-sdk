<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V4\Funding\Awards\Item;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\DTOs\Address;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Source extends DTO
{
    public Address $address;

    #[Required, Length(min: 1)]
    public Strings $name;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $funderId;
}

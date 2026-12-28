<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PressPackages\ById\Get\Response200\MediaContacts;

use \ElifeSDK\Collections\{PlaceArray, Strings};
use \ElifeSDK\DTOs\Name;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    public PlaceArray $affiliations;

    public Strings $emailAddresses;

    public Strings $phoneNumbers;
}

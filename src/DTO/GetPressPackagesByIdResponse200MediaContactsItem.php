<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{GetPressPackagesByIdResponse200MediaContactsItemAffiliations, Strings};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetPressPackagesByIdResponse200MediaContactsItem extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    public GetPressPackagesByIdResponse200MediaContactsItemAffiliations $affiliations;

    public Strings $emailAddresses;

    public Strings $phoneNumbers;
}

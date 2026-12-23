<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{GetProfilesByIdResponse200Affiliations, GetProfilesByIdResponse200EmailAddresses};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetProfilesByIdResponse200 extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public GetProfilesByIdResponse200Affiliations $affiliations;

    public GetProfilesByIdResponse200EmailAddresses $emailAddresses;
}

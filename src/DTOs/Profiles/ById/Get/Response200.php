<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Profiles\ById\Get;

use \ElifeSDK\Collections\Profiles\ById\Get\Response200\{Affiliations, EmailAddresses};
use \ElifeSDK\DTOs\Name;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Affiliations $affiliations;

    public EmailAddresses $emailAddresses;
}

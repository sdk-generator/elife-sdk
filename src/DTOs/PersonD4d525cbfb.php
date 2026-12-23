<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{PersonD4d525cbfbAffiliations, PersonD4d525cbfbEmailAddresses, PersonD4d525cbfbProfile};
use \ElifeSDK\DTOs\PersonD4d525cbfb\Name;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PersonD4d525cbfb extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public IIIFImage00be8b1611 $image;

    #[Required]
    public Type $type;

    public PersonD4d525cbfbAffiliations $affiliations;

    public string $competingInterests;

    public PersonD4d525cbfbEmailAddresses $emailAddresses;

    public PersonD4d525cbfbProfile $profile;

    public ResearchDetails $research;
}

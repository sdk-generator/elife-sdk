<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{
    GetPeopleByIdResponse200Affiliations, GetPeopleByIdResponse200EmailAddresses, GetPeopleByIdResponse200Profile
};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetPeopleByIdResponse200 extends DTO
{
    #[Required]
    public GetPeopleByIdResponse200Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public IIIFImage00be8b1611 $image;

    #[Required]
    public Type $type;

    public GetPeopleByIdResponse200Affiliations $affiliations;

    public string $competingInterests;

    public GetPeopleByIdResponse200EmailAddresses $emailAddresses;

    public GetPeopleByIdResponse200Profile $profile;

    public ResearchDetails $research;
}

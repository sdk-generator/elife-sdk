<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\People\ById\Get;

use \ElifeSDK\Collections\{ParagraphArray, PlaceArray};
use \ElifeSDK\Collections\People\ById\Get\Response200\EmailAddresses;
use \ElifeSDK\DTOs\{IIIFImage, ResearchDetails, Type};
use \ElifeSDK\DTOs\People\ById\Get\Response200\Name;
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

    public IIIFImage $image;

    #[Required]
    public Type $type;

    public PlaceArray $affiliations;

    public string $competingInterests;

    public EmailAddresses $emailAddresses;

    public ParagraphArray $profile;

    public ResearchDetails $research;
}

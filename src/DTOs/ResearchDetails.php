<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{ResearchDetailsExpertises, Strings};
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"expertises":{"uniqueItems":true},"focuses":{"uniqueItems":true},"organisms":{"uniqueItems":true}}}')]
final class ResearchDetails extends DTO
{
    #[Required, Items(min: 1)]
    public ResearchDetailsExpertises $expertises;

    #[Required]
    public Strings $focuses;

    public Strings $organisms;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Profiles\ById\Get\Response200\Affiliations;

use \ElifeSDK\DTOs\Place;
use \ElifeSDK\Enums\AccessLevel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public AccessLevel $access;

    #[Required]
    public Place $value;
}

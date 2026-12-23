<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class HasAttribution extends DTO
{
    public Strings $attribution;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Person7cf5c223c9 extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;
}

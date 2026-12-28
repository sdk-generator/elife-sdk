<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\ById\Get\Response200;

use \ElifeSDK\Collections\Interviews\ById\Get\Response200\Interviewee\Cv;
use \ElifeSDK\DTOs\Name;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Interviewee extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    public Cv $cv;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class NumberOfResultsWithEachSubject extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    #[Required, Range(min: 0)]
    public int $results;
}

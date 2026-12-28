<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\People\ById\Get\Response200;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Name extends DTO
{
    #[Required, NullableField]
    public mixed $index;

    #[Required, Length(min: 1)]
    public string $preferred;

    public mixed $givenNames;

    public mixed $surname;
}

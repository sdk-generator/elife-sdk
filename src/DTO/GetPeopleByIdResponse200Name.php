<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class GetPeopleByIdResponse200Name extends DTO
{
    #[Required, NullableField]
    public mixed $index;

    #[Required, Length(min: 1)]
    public string $preferred;

    public mixed $givenNames;

    public mixed $surname;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\People\Get;

use \ElifeSDK\Collections\PersonList\V1\PersonArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public PersonArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

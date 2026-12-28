<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Subjects\Get;

use \ElifeSDK\Collections\SubjectArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public SubjectArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

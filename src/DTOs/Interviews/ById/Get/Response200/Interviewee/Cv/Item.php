<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\ById\Get\Response200\Interviewee\Cv;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(min: 1)]
    public string $date;

    #[Required, Length(min: 1)]
    public string $text;
}

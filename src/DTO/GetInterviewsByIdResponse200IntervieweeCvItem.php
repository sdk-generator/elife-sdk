<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetInterviewsByIdResponse200IntervieweeCvItem extends DTO
{
    #[Required, Length(min: 1)]
    public string $date;

    #[Required, Length(min: 1)]
    public string $text;
}

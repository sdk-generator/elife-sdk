<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\Type5;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class GetRecommendationsByTypeByIdResponse200ItemsItemOption5 extends DTO
{
    public Type5 $type;

    #[Required, Length(min: 1)]
    public string $articleTitle;

    #[Required, Length(min: 1)]
    public string $authorLine;

    #[Required, Length(min: 1)]
    public string $journal;

    #[Required]
    public string $uri;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetBioprotocolArticleByIdResponse200ItemsItem extends DTO
{
    #[Required]
    public string $sectionId;

    #[Required]
    public bool $status;

    #[Required]
    public string $title;

    #[Required, Pattern('^https://')]
    public string $uri;
}

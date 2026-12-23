<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetBioprotocolArticleByIdResponse200Items;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class GetBioprotocolArticleByIdResponse200 extends DTO
{
    #[Required]
    public GetBioprotocolArticleByIdResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

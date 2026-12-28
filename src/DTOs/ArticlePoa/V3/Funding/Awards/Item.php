<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V3\Funding\Awards;

use \ElifeSDK\Collections\ArticlePoa\V3\Funding\Awards\Item\Recipients;
use \ElifeSDK\DTOs\ArticlePoa\V3\Funding\Awards\Item\Source;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Length(min: 1)]
    public string $awardId;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public Recipients $recipients;

    #[Required]
    public Source $source;
}

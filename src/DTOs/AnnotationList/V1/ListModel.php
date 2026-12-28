<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AnnotationList\V1;

use \ElifeSDK\Collections\AnnotationList\V1\ListModel\Items;
use \ElifeSDK\Enums\ContentListPrefix;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ListModel extends DTO
{
    #[Required, Length(min: 1)]
    public Items $items;

    #[Required]
    public ContentListPrefix $prefix;

    #[Wire('type')]
    public const string TYPE = 'list';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\Enums\GetSearchQueryTypeItem;
use \TypedArray\TypedCollection;

final class GetSearchQueryType extends TypedCollection
{
    protected GetSearchQueryTypeItem $type;
}

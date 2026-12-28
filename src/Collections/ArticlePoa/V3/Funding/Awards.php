<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ArticlePoa\V3\Funding;

use \ElifeSDK\DTOs\ArticlePoa\V3\Funding\Awards\Item;
use \TypedArray\TypedCollection;

final class Awards extends TypedCollection
{
    protected Item $type;
}

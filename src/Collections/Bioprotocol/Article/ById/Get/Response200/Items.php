<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Bioprotocol\Article\ById\Get\Response200;

use \ElifeSDK\DTOs\Bioprotocol\Article\ById\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}

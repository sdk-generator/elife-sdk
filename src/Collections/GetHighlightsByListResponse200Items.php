<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Highlights\ByListModel\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class GetHighlightsByListResponse200Items extends TypedCollection
{
    protected Item $type;
}

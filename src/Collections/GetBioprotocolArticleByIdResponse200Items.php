<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Bioprotocol\Article\ById\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class GetBioprotocolArticleByIdResponse200Items extends TypedCollection
{
    protected Item $type;
}

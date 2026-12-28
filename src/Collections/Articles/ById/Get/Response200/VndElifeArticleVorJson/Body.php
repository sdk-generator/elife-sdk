<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Articles\ById\Get\Response200\VndElifeArticleVorJson;

use \ElifeSDK\DTOs\Articles\ById\Get\Response200\VndElifeArticleVorJson\Body\Item;
use \TypedArray\TypedCollection;

final class Body extends TypedCollection
{
    protected Item $type;
}

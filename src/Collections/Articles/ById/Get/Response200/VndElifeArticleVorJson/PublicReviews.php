<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Articles\ById\Get\Response200\VndElifeArticleVorJson;

use \ElifeSDK\DTOs\Articles\ById\Get\Response200\VndElifeArticleVorJson\PublicReviews\Item;
use \TypedArray\TypedCollection;

final class PublicReviews extends TypedCollection
{
    protected Item $type;
}

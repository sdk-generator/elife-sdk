<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002\Body\Item;
use \TypedArray\TypedCollection;

final class GetArticlesByIdVersionsByVersionResponse2002Body extends TypedCollection
{
    protected Item $type;
}

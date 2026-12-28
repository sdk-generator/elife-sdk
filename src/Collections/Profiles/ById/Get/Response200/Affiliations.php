<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Profiles\ById\Get\Response200;

use \ElifeSDK\DTOs\Profiles\ById\Get\Response200\Affiliations\Item;
use \TypedArray\TypedCollection;

final class Affiliations extends TypedCollection
{
    protected Item $type;
}

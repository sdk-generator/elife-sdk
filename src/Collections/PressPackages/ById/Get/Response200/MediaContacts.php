<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PressPackages\ById\Get\Response200;

use \ElifeSDK\DTOs\PressPackages\ById\Get\Response200\MediaContacts\Item;
use \TypedArray\TypedCollection;

final class MediaContacts extends TypedCollection
{
    protected Item $type;
}

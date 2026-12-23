<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\PressPackages\ById\Get\Response200\MediaContacts\Item;
use \TypedArray\TypedCollection;

final class GetPressPackagesByIdResponse200MediaContacts extends TypedCollection
{
    protected Item $type;
}

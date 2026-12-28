<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\People\ById\Get\Response200;

use \ElifeSDK\DTOs\People\ById\Get\Response200\EmailAddresses\Item;
use \TypedArray\TypedCollection;

final class EmailAddresses extends TypedCollection
{
    protected Item $type;
}

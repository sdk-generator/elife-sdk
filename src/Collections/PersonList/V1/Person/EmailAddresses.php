<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PersonList\V1\Person;

use \ElifeSDK\DTOs\PersonList\V1\Person\EmailAddresses\Item;
use \TypedArray\TypedCollection;

final class EmailAddresses extends TypedCollection
{
    protected Item $type;
}

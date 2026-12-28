<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PersonList\V1;

use \ElifeSDK\DTOs\PersonList\V1\Person;
use \TypedArray\TypedCollection;

final class PersonArray extends TypedCollection
{
    protected Person $type;
}

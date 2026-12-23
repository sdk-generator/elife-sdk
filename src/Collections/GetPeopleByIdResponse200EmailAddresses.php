<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\People\ById\Get\Response200\EmailAddresses\Item;
use \TypedArray\TypedCollection;

final class GetPeopleByIdResponse200EmailAddresses extends TypedCollection
{
    protected Item $type;
}

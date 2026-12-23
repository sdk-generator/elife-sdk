<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Place;
use \TypedArray\TypedCollection;

final class GetPeopleByIdResponse200Affiliations extends TypedCollection
{
    protected Place $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Profiles\ById\Get\Response200\Affiliations\Item;
use \TypedArray\TypedCollection;

final class GetProfilesByIdResponse200Affiliations extends TypedCollection
{
    protected Item $type;
}

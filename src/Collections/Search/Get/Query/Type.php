<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Search\Get\Query;

use \ElifeSDK\Enums\Search\Get\QueryType;
use \TypedArray\TypedCollection;

final class Type extends TypedCollection
{
    protected QueryType $type;
}

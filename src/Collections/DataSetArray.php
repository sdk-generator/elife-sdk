<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\DataSet;
use \TypedArray\TypedCollection;

final class DataSetArray extends TypedCollection
{
    protected DataSet $type;
}

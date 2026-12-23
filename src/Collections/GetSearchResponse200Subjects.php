<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\NumberOfResultsWithEachSubject;
use \TypedArray\TypedCollection;

final class GetSearchResponse200Subjects extends TypedCollection
{
    protected NumberOfResultsWithEachSubject $type;
}

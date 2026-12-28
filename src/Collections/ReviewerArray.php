<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Reviewer;
use \TypedArray\TypedCollection;

final class ReviewerArray extends TypedCollection
{
    protected Reviewer $type;
}

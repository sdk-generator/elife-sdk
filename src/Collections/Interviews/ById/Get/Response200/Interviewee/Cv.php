<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Interviews\ById\Get\Response200\Interviewee;

use \ElifeSDK\DTOs\Interviews\ById\Get\Response200\Interviewee\Cv\Item;
use \TypedArray\TypedCollection;

final class Cv extends TypedCollection
{
    protected Item $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\EventSnippet;
use \TypedArray\TypedCollection;

final class EventSnippetArray extends TypedCollection
{
    protected EventSnippet $type;
}

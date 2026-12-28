<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\PersonSnippet;
use \TypedArray\TypedCollection;

final class PersonSnippetArray extends TypedCollection
{
    protected PersonSnippet $type;
}

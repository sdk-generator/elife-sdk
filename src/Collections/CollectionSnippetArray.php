<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\CollectionSnippet;
use \TypedArray\TypedCollection;

final class CollectionSnippetArray extends TypedCollection
{
    protected CollectionSnippet $type;
}

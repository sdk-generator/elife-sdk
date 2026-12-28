<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\DigestSnippet;
use \TypedArray\TypedCollection;

final class DigestSnippetArray extends TypedCollection
{
    protected DigestSnippet $type;
}

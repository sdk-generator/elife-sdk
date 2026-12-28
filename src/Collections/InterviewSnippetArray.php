<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\InterviewSnippet;
use \TypedArray\TypedCollection;

final class InterviewSnippetArray extends TypedCollection
{
    protected InterviewSnippet $type;
}

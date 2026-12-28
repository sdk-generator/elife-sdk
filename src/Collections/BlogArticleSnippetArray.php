<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\BlogArticleSnippet;
use \TypedArray\TypedCollection;

final class BlogArticleSnippetArray extends TypedCollection
{
    protected BlogArticleSnippet $type;
}

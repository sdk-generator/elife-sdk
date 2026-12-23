<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\JobAdvertSnippet;
use \TypedArray\TypedCollection;

final class GetJobAdvertsResponse200Items extends TypedCollection
{
    protected JobAdvertSnippet $type;
}

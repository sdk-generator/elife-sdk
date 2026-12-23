<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\ProfileSnippet;
use \TypedArray\TypedCollection;

final class GetProfilesResponse200Items extends TypedCollection
{
    protected ProfileSnippet $type;
}

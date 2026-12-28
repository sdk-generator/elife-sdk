<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\AnnotationList\V1\ListModel;

use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    /** @var string|array<array-key, mixed> */
    protected string|array $type;
}

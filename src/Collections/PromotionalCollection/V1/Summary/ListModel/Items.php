<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollection\V1\Summary\ListModel;

use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    /** @var string|array<array-key, mixed> */
    protected string|array $type;
}

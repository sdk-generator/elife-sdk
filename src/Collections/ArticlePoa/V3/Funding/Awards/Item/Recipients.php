<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ArticlePoa\V3\Funding\Awards\Item;

use \ElifeSDK\DTOs\ArticlePoa\V3\Funding\Awards\Item\Recipients\Item\{Option1, Option2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Recipients extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2 $type;
}

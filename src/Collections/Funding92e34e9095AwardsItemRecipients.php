<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Funding92e34e9095\Awards\Item\Recipients\Item\{Option1, Option2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Funding92e34e9095AwardsItemRecipients extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2 $type;
}

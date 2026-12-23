<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\FundingA2f7688517\Awards\Item\Recipients\Item\{Option1, Option2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FundingA2f7688517AwardsItemRecipients extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2 $type;
}

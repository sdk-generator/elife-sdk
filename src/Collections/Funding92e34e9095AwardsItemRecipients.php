<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTO\{Funding92e34e9095AwardsItemRecipientsItemOption1, Funding92e34e9095AwardsItemRecipientsItemOption2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Funding92e34e9095AwardsItemRecipients extends TypedCollection
{
    #[Discriminator('type')]
    protected Funding92e34e9095AwardsItemRecipientsItemOption1|Funding92e34e9095AwardsItemRecipientsItemOption2 $type;
}

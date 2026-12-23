<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTO\{FundingA2f7688517AwardsItemRecipientsItemOption1, FundingA2f7688517AwardsItemRecipientsItemOption2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FundingA2f7688517AwardsItemRecipients extends TypedCollection
{
    #[Discriminator('type')]
    protected FundingA2f7688517AwardsItemRecipientsItemOption1|FundingA2f7688517AwardsItemRecipientsItemOption2 $type;
}

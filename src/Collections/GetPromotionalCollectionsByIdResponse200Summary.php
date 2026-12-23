<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{List959940d20b, Paragraph};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class GetPromotionalCollectionsByIdResponse200Summary extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|List959940d20b $type;
}

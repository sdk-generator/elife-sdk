<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollectionQuestion;

use \ElifeSDK\DTOs\Paragraph;
use \ElifeSDK\DTOs\PromotionalCollection\V1\Summary\ListModel;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Answer extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|ListModel $type;
}

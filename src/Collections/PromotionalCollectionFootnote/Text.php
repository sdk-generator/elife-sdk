<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollectionFootnote;

use \ElifeSDK\DTOs\{MathML, Paragraph};
use \ElifeSDK\DTOs\PromotionalCollection\V1\Summary\ListModel;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Text extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|ListModel|MathML $type;
}

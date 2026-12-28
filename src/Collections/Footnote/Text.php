<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Footnote;

use \ElifeSDK\DTOs\{MathML, Paragraph};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Text extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|MathML $type;
}

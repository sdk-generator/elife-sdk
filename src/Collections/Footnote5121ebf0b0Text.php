<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{List959940d20b, MathML, Paragraph};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Footnote5121ebf0b0Text extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|List959940d20b|MathML $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{MathML, Paragraph};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FootnoteC7c0f1aabcText extends TypedCollection
{
    #[Discriminator('type')]
    protected Paragraph|MathML $type;
}

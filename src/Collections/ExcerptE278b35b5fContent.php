<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{Code, List09c362005e, MathML, Paragraph, TableCded99e71e};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ExcerptE278b35b5fContent extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|List09c362005e|MathML|Paragraph|TableCded99e71e $type;
}

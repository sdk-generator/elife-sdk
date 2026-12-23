<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{Code, ListD2263559aa, MathML, Paragraph, TableCded99e71e};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Excerpt892f9da099Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListD2263559aa|MathML|Paragraph|TableCded99e71e $type;
}

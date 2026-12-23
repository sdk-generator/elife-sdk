<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{Code, ListA5a8b364ca, MathML, Paragraph, TableCded99e71e};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Excerpt27bcd93f89Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListA5a8b364ca|MathML|Paragraph|TableCded99e71e $type;
}

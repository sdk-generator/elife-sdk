<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{Code, ListF02a5038ba, MathML, Paragraph, TableCded99e71e};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Excerpt3f203b3a0fContent extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListF02a5038ba|MathML|Paragraph|TableCded99e71e $type;
}

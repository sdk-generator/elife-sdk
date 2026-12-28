<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Excerpt;

use \ElifeSDK\DTOs\{Code, ListModel, MathML, Paragraph, Table};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListModel|MathML|Paragraph|Table $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ContentExcerpt;

use \ElifeSDK\DTOs\{Code, ContentList, MathML, Paragraph, Table};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ContentList|MathML|Paragraph|Table $type;
}

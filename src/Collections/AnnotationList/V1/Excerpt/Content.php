<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\AnnotationList\V1\Excerpt;

use \ElifeSDK\DTOs\{Code, MathML, Paragraph, Table};
use \ElifeSDK\DTOs\AnnotationList\V1\ListModel;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListModel|MathML|Paragraph|Table $type;
}

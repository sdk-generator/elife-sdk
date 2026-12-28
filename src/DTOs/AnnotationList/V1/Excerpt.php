<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AnnotationList\V1;

use \ElifeSDK\Collections\AnnotationList\V1\Excerpt\Content;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Excerpt extends DTO
{
    public string $cite;

    #[Required, Length(min: 1)]
    public Content $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

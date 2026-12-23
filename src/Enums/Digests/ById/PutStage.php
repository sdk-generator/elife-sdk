<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Digests\ById;

enum PutStage: string
{
    case Preview = 'preview';
    case Published = 'published';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get;

enum Response200Stage: string
{
    case Preview = 'preview';
    case Published = 'published';
}

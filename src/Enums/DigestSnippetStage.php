<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum DigestSnippetStage: string
{
    case Preview = 'preview';
    case Published = 'published';
}

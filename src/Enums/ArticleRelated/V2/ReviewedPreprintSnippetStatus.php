<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\ArticleRelated\V2;

enum ReviewedPreprintSnippetStatus: string
{
    case FinalModel = 'final';
    case Reviewed = 'reviewed';
}

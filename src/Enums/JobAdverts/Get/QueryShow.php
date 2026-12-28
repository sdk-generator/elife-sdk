<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\JobAdverts\Get;

enum QueryShow: string
{
    case All = 'all';
    case Closed = 'closed';
    case Open = 'open';
}

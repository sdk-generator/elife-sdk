<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - Events.Get.Query.Show
 * - JobAdverts.Get.Query.Show
 */
enum ShowEnum: string
{
    case All = 'all';
    case Closed = 'closed';
    case Open = 'open';
}

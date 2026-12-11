<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - List.Prefix
 * - List11.Prefix
 * - List2.Prefix
 * - List3.Prefix
 * - List35.Prefix
 * - List36.Prefix
 */
enum PrefixEnum: string
{
    case AlphaLower = 'alpha-lower';
    case AlphaUpper = 'alpha-upper';
    case Bullet = 'bullet';
    case None = 'none';
    case Number = 'number';
    case RomanLower = 'roman-lower';
    case RomanUpper = 'roman-upper';
}

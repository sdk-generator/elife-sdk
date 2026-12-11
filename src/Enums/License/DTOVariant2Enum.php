<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\License;

/**
 * Used by:
 * - AllOfCopyrightDTOVariant2.License
 * - AllOfCopyrightDTO2Variant2.License
 * - AllOfCopyrightDTO3Variant2.License
 * - AllOfCopyrightDTO4Variant2.License
 * - AllOfAllOfArticlePoaResponseCopyrightResponseVariant2.License
 * - AllOfAllOfArticleVorResponseCopyrightResponseVariant2.License
 * - AllOfAllOfArticlePoaResponseCopyrightResponse2Variant2.License
 * - AllOfAllOfArticleVorResponseCopyrightResponse2Variant2.License
 */
enum DTOVariant2Enum: string
{
    case CCBY10 = 'CC-BY-1.0';
    case CCBY20 = 'CC-BY-2.0';
    case CCBY25 = 'CC-BY-2.5';
    case CCBY30 = 'CC-BY-3.0';
    case CCBY40 = 'CC-BY-4.0';
}

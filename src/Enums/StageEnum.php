<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - ArticleSnippet.Stage
 * - ArticleSnippet14.Stage
 * - ArticleSnippet2.Stage
 * - ArticleSnippet9.Stage
 * - ArticleVoRSnippet.Stage
 * - ArticleVoRSnippet10.Stage
 * - ArticleVoRSnippet2.Stage
 * - ArticleVoRSnippet23.Stage
 * - ArticleVoRSnippet7.Stage
 * - AllOfContent15Variant3DTOVariant2.Stage
 * - AllOfContent18Variant3DTOVariant2.Stage
 * - AllOfContent18Variant3DTOVariant5.Stage
 * - and 27 more
 */
enum StageEnum: string
{
    case Preview = 'preview';
    case Published = 'published';
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Status;

/**
 * Used by:
 * - ArticleVoRSnippet.Status
 * - ArticleVoRSnippet10.Status
 * - ArticleVoRSnippet2.Status
 * - ArticleVoRSnippet23.Status
 * - ArticleVoRSnippet7.Status
 * - Articles.ById.Get.AllOfArticleVorResponse.Status
 * - Articles.ById.Versions.ByVersion.Get.AllOfArticleVorResponse.Status
 * - AllOfItemsVariant1ResponseVariant2.Status
 */
enum RSnippetEnum: string
{
    case Vor = 'vor';
}

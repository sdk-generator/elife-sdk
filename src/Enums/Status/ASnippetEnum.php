<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Status;

/**
 * Used by:
 * - ArticlePoASnippet.Status
 * - ArticlePoASnippet10.Status
 * - ArticlePoASnippet2.Status
 * - ArticlePoASnippet7.Status
 * - Articles.ById.Get.AllOfArticlePoaResponse.Status
 * - Articles.ById.Versions.ByVersion.Get.AllOfArticlePoaResponse.Status
 * - AllOfItemsVariant1ResponseVariant1.Status
 */
enum ASnippetEnum: string
{
    case Poa = 'poa';
}

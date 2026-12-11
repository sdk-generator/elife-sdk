<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Type;

/**
 * Used by:
 * - ArticleSnippet.Type
 * - ArticleSnippet14.Type
 * - ArticleSnippet2.Type
 * - ArticleSnippet9.Type
 * - ArticleVoRSnippet.Type
 * - ArticleVoRSnippet10.Type
 * - ArticleVoRSnippet2.Type
 * - ArticleVoRSnippet23.Type
 * - ArticleVoRSnippet7.Type
 * - Articles.ById.Get.AllOfArticlePoaResponse.Type
 * - Articles.ById.Get.AllOfArticleVorResponse.Type
 * - Articles.ById.Versions.ByVersion.Get.AllOfArticlePoaResponse.Type
 * - and 3 more
 */
enum ArticleSnippetEnum: string
{
    case Correction = 'correction';
    case Editorial = 'editorial';
    case ExpressionConcern = 'expression-concern';
    case Feature = 'feature';
    case Insight = 'insight';
    case RegisteredReport = 'registered-report';
    case ReplicationStudy = 'replication-study';
    case ResearchAdvance = 'research-advance';
    case ResearchArticle = 'research-article';
    case ResearchCommunication = 'research-communication';
    case Retraction = 'retraction';
    case ReviewArticle = 'review-article';
    case ScientificCorrespondence = 'scientific-correspondence';
    case ShortReport = 'short-report';
    case ToolsResources = 'tools-resources';
}

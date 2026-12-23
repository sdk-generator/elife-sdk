<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum GetSearchQueryTypeItem: string
{
    case BlogArticle = 'blog-article';
    case Collection = 'collection';
    case Correction = 'correction';
    case Editorial = 'editorial';
    case ExpressionConcern = 'expression-concern';
    case Feature = 'feature';
    case Insight = 'insight';
    case Interview = 'interview';
    case LabsPost = 'labs-post';
    case PodcastEpisode = 'podcast-episode';
    case RegisteredReport = 'registered-report';
    case ReplicationStudy = 'replication-study';
    case ResearchAdvance = 'research-advance';
    case ResearchArticle = 'research-article';
    case ResearchCommunication = 'research-communication';
    case Retraction = 'retraction';
    case ReviewArticle = 'review-article';
    case ReviewedPreprint = 'reviewed-preprint';
    case ScientificCorrespondence = 'scientific-correspondence';
    case ShortReport = 'short-report';
    case ToolsResources = 'tools-resources';
}

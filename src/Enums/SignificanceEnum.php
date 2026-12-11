<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - ArticleVoRSnippet.ElifeAssessment.SignificanceItem
 * - ArticleVoRSnippet10.ElifeAssessment.SignificanceItem
 * - ArticleVoRSnippet2.ElifeAssessment.SignificanceItem
 * - ArticleVoRSnippet23.ElifeAssessment.SignificanceItem
 * - ArticleVoRSnippet7.ElifeAssessment.SignificanceItem
 * - AllOfContent18Variant3DTOVariant5.ElifeAssessment.SignificanceItem
 * - AllOfContent64Variant3DTOVariant5.ElifeAssessment.SignificanceItem
 * - HasElifeAssessment.ElifeAssessment.SignificanceItem
 * - HasElifeAssessment2.ElifeAssessment.SignificanceItem
 * - HasElifeAssessment23.ElifeAssessment.SignificanceItem
 * - Articles.ById.Get.AllOfArticleVorResponse.ElifeAssessment.SignificanceItem
 * - AllOfByIdRelatedResponseVariant3.ElifeAssessment.SignificanceItem
 * - and 8 more
 */
enum SignificanceEnum: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case Useful = 'useful';
    case Valuable = 'valuable';
}

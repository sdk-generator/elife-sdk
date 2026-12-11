<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - ArticleVoRSnippet.ElifeAssessment.StrengthItem
 * - ArticleVoRSnippet10.ElifeAssessment.StrengthItem
 * - ArticleVoRSnippet2.ElifeAssessment.StrengthItem
 * - ArticleVoRSnippet23.ElifeAssessment.StrengthItem
 * - ArticleVoRSnippet7.ElifeAssessment.StrengthItem
 * - AllOfContent18Variant3DTOVariant5.ElifeAssessment.StrengthItem
 * - AllOfContent64Variant3DTOVariant5.ElifeAssessment.StrengthItem
 * - HasElifeAssessment.ElifeAssessment.StrengthItem
 * - HasElifeAssessment2.ElifeAssessment.StrengthItem
 * - HasElifeAssessment23.ElifeAssessment.StrengthItem
 * - Articles.ById.Get.AllOfArticleVorResponse.ElifeAssessment.StrengthItem
 * - AllOfByIdRelatedResponseVariant3.ElifeAssessment.StrengthItem
 * - and 8 more
 */
enum StrengthEnum: string
{
    case Compelling = 'compelling';
    case Convincing = 'convincing';
    case Exceptional = 'exceptional';
    case Inadequate = 'inadequate';
    case Incomplete = 'incomplete';
    case Solid = 'solid';
}

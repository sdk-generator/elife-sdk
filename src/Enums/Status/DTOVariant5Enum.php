<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Status;

/**
 * Used by:
 * - AllOfContent18Variant3DTOVariant5.Status
 * - AllOfContent64Variant3DTOVariant5.Status
 * - ReviewedPreprintSnippet.Status
 * - ReviewedPreprintSnippet2.Status
 * - ReviewedPreprintSnippet6.Status
 * - ReviewedPreprintSnippet8.Status
 * - AllOfByIdRelatedResponseVariant3.Status
 * - AllOfItemsVariant3Response2Variant6.Status
 * - AllOfItemsVariant3Response3Variant6.Status
 * - AllOfResponse2Variant3Response2Variant1.Status
 * - AllOfItemsVariant2ResponseVariant2.Status
 * - ReviewedPreprints.ById.Get.AllOfResponse.Status
 * - and 1 more
 */
enum DTOVariant5Enum: string
{
    case Final_ = 'final';
    case Reviewed = 'reviewed';
}

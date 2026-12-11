<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - AccessLevel
 * - Person21.EmailAddressesItem.Access
 * - Annotations.Get.Query.Access
 * - Annotations.Get.ItemsItem.Access
 * - People.ById.Get.AllOfResponse.EmailAddressesItem.Access
 */
enum AccessLevelEnum: string
{
    case Public_ = 'public';
    case Restricted = 'restricted';
}

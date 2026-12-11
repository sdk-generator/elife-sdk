<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - Annotations.Get.Query.Order
 * - AnnualReports.Get.Query.Order
 * - Articles.Get.Query.Order
 * - BlogArticles.Get.Query.Order
 * - Collections.Get.Query.Order
 * - Community.Get.Query.Order
 * - Covers.Get.Query.Order
 * - Digests.Get.Query.Order
 * - Events.Get.Query.Order
 * - Highlights.ByListResource.Get.Query.Order
 * - Interviews.Get.Query.Order
 * - JobAdverts.Get.Query.Order
 * - and 11 more
 */
enum OrderEnum: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}

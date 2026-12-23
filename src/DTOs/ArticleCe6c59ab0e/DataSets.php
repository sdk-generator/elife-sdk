<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticleCe6c59ab0e;

use \ElifeSDK\Collections\{
    ArticleCe6c59ab0eDataSetsAvailability, ArticleCe6c59ab0eDataSetsGenerated, ArticleCe6c59ab0eDataSetsUsed
};
use \SDKRuntime\Models\DTO;

final class DataSets extends DTO
{
    public ArticleCe6c59ab0eDataSetsAvailability $availability;

    public ArticleCe6c59ab0eDataSetsGenerated $generated;

    public ArticleCe6c59ab0eDataSetsUsed $used;
}

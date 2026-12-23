<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{
    Article8a8f61ea33DataSetsAvailability, Article8a8f61ea33DataSetsGenerated, Article8a8f61ea33DataSetsUsed
};
use \SDKRuntime\Models\DTO;

final class Article8a8f61ea33DataSets extends DTO
{
    public Article8a8f61ea33DataSetsAvailability $availability;

    public Article8a8f61ea33DataSetsGenerated $generated;

    public Article8a8f61ea33DataSetsUsed $used;
}

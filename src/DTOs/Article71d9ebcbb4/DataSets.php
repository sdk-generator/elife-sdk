<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Article71d9ebcbb4;

use \ElifeSDK\Collections\{
    Article71d9ebcbb4DataSetsAvailability, Article71d9ebcbb4DataSetsGenerated, Article71d9ebcbb4DataSetsUsed
};
use \SDKRuntime\Models\DTO;

final class DataSets extends DTO
{
    public Article71d9ebcbb4DataSetsAvailability $availability;

    public Article71d9ebcbb4DataSetsGenerated $generated;

    public Article71d9ebcbb4DataSetsUsed $used;
}

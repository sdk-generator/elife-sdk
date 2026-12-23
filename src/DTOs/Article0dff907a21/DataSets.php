<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Article0dff907a21;

use \ElifeSDK\Collections\{
    Article0dff907a21DataSetsAvailability, Article0dff907a21DataSetsGenerated, Article0dff907a21DataSetsUsed
};
use \SDKRuntime\Models\DTO;

final class DataSets extends DTO
{
    public Article0dff907a21DataSetsAvailability $availability;

    public Article0dff907a21DataSetsGenerated $generated;

    public Article0dff907a21DataSetsUsed $used;
}

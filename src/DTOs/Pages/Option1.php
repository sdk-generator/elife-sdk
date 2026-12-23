<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Pages;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required, Pattern('^[A-Za-z0-9\\.]+$')]
    public string $first;

    #[Required, Pattern('^[A-Za-z0-9\\.]+$')]
    public string $last;

    #[Required, Pattern('^([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?)(, ([A-Za-z0-9\\.]+(–[A-Za-z0-9\\.]+)?))*$')]
    public string $range;
}

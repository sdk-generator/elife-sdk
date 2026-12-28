<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AbstractModel\Content;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AbstractModel extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;
}

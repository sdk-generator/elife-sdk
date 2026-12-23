<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AbstractModelContent;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AbstractModel extends DTO
{
    #[Required, Items(min: 1)]
    public AbstractModelContent $content;
}

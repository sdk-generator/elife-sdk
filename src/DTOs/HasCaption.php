<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\AssetFile\Caption;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class HasCaption extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;
}

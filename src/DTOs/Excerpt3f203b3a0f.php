<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Excerpt3f203b3a0fContent;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Excerpt3f203b3a0f extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public Excerpt3f203b3a0fContent $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

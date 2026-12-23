<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Excerpt892f9da099Content;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Excerpt892f9da099 extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public Excerpt892f9da099Content $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

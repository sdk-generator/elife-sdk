<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Excerpt27bcd93f89Content;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Excerpt27bcd93f89 extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public Excerpt27bcd93f89Content $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

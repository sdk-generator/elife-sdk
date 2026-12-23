<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Excerpt978dfd92c4Content;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Excerpt978dfd92c4 extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public Excerpt978dfd92c4Content $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

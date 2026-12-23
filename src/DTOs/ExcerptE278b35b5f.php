<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ExcerptE278b35b5fContent;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ExcerptE278b35b5f extends DTO
{
    public string $cite;

    #[Required, Items(min: 1)]
    public ExcerptE278b35b5fContent $content;

    #[Wire('type')]
    public const string TYPE = 'excerpt';
}

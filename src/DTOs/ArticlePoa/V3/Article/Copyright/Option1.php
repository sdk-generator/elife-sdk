<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoa\V3\Article\Copyright;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Wire('license')]
    public const string LICENSE = 'CC0-1.0';

    #[Required, Length(min: 1)]
    public string $statement;
}

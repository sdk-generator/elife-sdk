<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Article8a8f61ea33CopyrightOption1 extends DTO
{
    #[Wire('license')]
    public const string LICENSE = 'CC0-1.0';

    #[Required, Length(min: 1)]
    public string $statement;
}

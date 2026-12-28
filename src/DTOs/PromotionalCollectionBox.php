<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionBox\Content;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionBox extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $label;

    #[Required, Length(min: 1)]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'box';
}

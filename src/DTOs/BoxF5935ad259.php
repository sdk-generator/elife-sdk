<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\BoxF5935ad259Content;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"doi":["id"]}}]}')]
final class BoxF5935ad259 extends DTO
{
    #[Required, Items(min: 1)]
    public BoxF5935ad259Content $content;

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

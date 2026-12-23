<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Box2477af7b20Content;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"doi":["id"]}}]}')]
final class Box2477af7b20 extends DTO
{
    #[Required, Items(min: 1)]
    public Box2477af7b20Content $content;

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

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Footnote5121ebf0b0Text;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"id":["label"],"label":["id"]}}]}')]
final class Footnote5121ebf0b0 extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $label;

    #[Required, Items(min: 1)]
    public Footnote5121ebf0b0Text $text;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\FootnoteC7c0f1aabcText;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"id":["label"],"label":["id"]}}]}')]
final class FootnoteC7c0f1aabc extends DTO
{
    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $label;

    #[Required, Items(min: 1)]
    public FootnoteC7c0f1aabcText $text;
}

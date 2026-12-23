<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002\Body;

use \ElifeSDK\Collections\SectionA4f3b01790Content;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"required":["id"]}]}')]
final class Item extends DTO
{
    #[Required, Items(min: 1)]
    public SectionA4f3b01790Content $content;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'section';
}

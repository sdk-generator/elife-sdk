<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AbstractModel\Content\Item;

use \ElifeSDK\Collections\AbstractModelContentItemOption1Content;
use \ElifeSDK\Enums\AbstractModel\Content\Item\Option1Type;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Items(min: 1)]
    public AbstractModelContentItemOption1Content $content;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $title;

    public Option1Type $type;
}

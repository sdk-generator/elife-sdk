<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\AbstractModel\Content\Item;

use \ElifeSDK\Collections\ParagraphArray;
use \ElifeSDK\Enums\AbstractModel\Content\Item\Option1Type;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Length(min: 1)]
    public ParagraphArray $content;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $title;

    public Option1Type $type;
}

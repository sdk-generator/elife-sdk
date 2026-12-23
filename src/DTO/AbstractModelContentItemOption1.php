<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\AbstractModelContentItemOption1Content;
use \ElifeSDK\Enums\Type7;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AbstractModelContentItemOption1 extends DTO
{
    #[Items(min: 1)]
    public AbstractModelContentItemOption1Content $content;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Length(min: 1)]
    public string $title;

    public Type7 $type;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ArticlePoASnippetC85b0e7913;

use \ElifeSDK\DTOs\IIIFImage00be8b1611;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}]}')]
final class Image extends DTO
{
    public IIIFImage00be8b1611 $social;

    public IIIFImage00be8b1611 $thumbnail;
}

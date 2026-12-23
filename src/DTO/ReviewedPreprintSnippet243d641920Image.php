<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}]}')]
final class ReviewedPreprintSnippet243d641920Image extends DTO
{
    public IIIFImage7d42962876 $social;

    public IIIFImage7d42962876 $thumbnail;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}]}')]
final class ReviewedPreprintSnippetD8d86e7646Image extends DTO
{
    public IIIFImage7d42962876 $social;

    public IIIFImage7d42962876 $thumbnail;
}

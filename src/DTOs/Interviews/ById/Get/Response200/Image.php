<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\ById\Get\Response200;

use \ElifeSDK\DTOs\IIIFImage7d42962876;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}]}')]
final class Image extends DTO
{
    public IIIFImage7d42962876 $thumbnail;

    public IIIFImage7d42962876 $social;
}

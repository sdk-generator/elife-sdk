<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetLabsPostsByIdResponse200Image extends DTO
{
    #[Required]
    public IIIFImage7d42962876 $thumbnail;

    public IIIFImage7d42962876 $social;
}

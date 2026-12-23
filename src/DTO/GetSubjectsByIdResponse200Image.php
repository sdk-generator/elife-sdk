<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetSubjectsByIdResponse200Image extends DTO
{
    #[Required]
    public IIIFImage00be8b1611 $banner;

    #[Required]
    public IIIFImage00be8b1611 $thumbnail;
}

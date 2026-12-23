<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ProfileF637c181f1Content;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ProfileF637c181f1 extends DTO
{
    #[Required, Items(min: 1)]
    public ProfileF637c181f1Content $content;

    #[Required]
    public IIIFImage7d42962876 $image;

    #[Wire('type')]
    public const string TYPE = 'profile';
}

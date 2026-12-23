<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Profile52a68c19aeContent;
use \SDKRuntime\Attributes\{Items, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Profile52a68c19ae extends DTO
{
    #[Required, Items(min: 1)]
    public Profile52a68c19aeContent $content;

    #[Required]
    public IIIFImage7d42962876 $image;

    #[Wire('type')]
    public const string TYPE = 'profile';
}

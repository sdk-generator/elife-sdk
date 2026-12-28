<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ParagraphArray;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Profile extends DTO
{
    #[Required, Length(min: 1)]
    public ParagraphArray $content;

    #[Required]
    public IIIFImage $image;

    #[Wire('type')]
    public const string TYPE = 'profile';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ContentSection\Content;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ContentSection extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'section';
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class PodcastEpisodeChapter05fc4c4f21 extends DTO
{
    public string $impactStatement;

    public string $longTitle;

    #[Required, Range(min: 1)]
    public int $number;

    #[Required, Range(min: 0)]
    public int $time;

    #[Required]
    public string $title;
}

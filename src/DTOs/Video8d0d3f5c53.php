<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{AssetFile2d4fe0e030Caption, Strings, Video8d0d3f5c53Sources};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Video8d0d3f5c53 extends DTO
{
    #[Items(min: 1)]
    public AssetFile2d4fe0e030Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    public bool $autoplay;

    #[Required, Range(min: 1)]
    public int $height;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    public bool $loop;

    public IIIFImage7d42962876 $placeholder;

    #[Required, Items(min: 1)]
    public Video8d0d3f5c53Sources $sources;

    #[Wire('type')]
    public const string TYPE = 'video';

    #[Required, Range(min: 1)]
    public int $width;
}

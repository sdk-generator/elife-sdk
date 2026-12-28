<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Collections\PromotionalCollectionAssetFile\Caption;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionAssetFile extends DTO
{
    #[Length(min: 1)]
    public Caption $caption;

    #[Length(min: 1)]
    public string $title;

    public Strings $attribution;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $label;

    #[Required, Pattern('^[A-Za-z0-9_. ()-]+\\.[a-z0-9]+$')]
    public string $filename;

    #[Required, Pattern('^([a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\*_\\-\\+{}\\|\'.`~]+=(([a-zA-Z0-9\\.\\-]+)|(".+")))*$')]
    public string $mediaType;

    #[Required]
    public string $uri;
}

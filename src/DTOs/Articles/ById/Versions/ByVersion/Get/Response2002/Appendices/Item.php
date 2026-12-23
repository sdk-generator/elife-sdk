<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002\Appendices;

use \ElifeSDK\Collections\GetArticlesByIdVersionsByVersionResponse2002AppendicesItemContent;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002AppendicesItemContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;
}

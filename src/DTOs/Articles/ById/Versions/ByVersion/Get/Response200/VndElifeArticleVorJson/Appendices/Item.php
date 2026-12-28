<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\Appendices;

use \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\Appendices\Item\Content;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Length(min: 1)]
    public Content $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;
}

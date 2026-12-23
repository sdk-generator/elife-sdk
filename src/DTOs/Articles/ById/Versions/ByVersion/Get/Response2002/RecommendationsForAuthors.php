<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002;

use \ElifeSDK\Collections\GetArticlesByIdVersionsByVersionResponse2002RecommendationsForAuthorsContent;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RecommendationsForAuthors extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002RecommendationsForAuthorsContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;
}

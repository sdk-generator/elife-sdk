<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetArticlesByIdVersionsByVersionResponse2002AuthorResponseContent;
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetArticlesByIdVersionsByVersionResponse2002AuthorResponse extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002AuthorResponseContent $content;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;
}

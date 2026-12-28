<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\BlogArticles\Get;

use \ElifeSDK\Collections\BlogArticleSnippetArray;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public BlogArticleSnippetArray $items;

    #[Required, Range(min: 0)]
    public int $total;
}

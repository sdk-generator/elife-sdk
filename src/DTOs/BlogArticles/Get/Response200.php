<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\BlogArticles\Get;

use \ElifeSDK\Collections\GetBlogArticlesResponse200Items;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetBlogArticlesResponse200Items $items;

    #[Required, Range(min: 0)]
    public int $total;
}

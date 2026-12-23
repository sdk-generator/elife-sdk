<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{BlogArticleSnippet94f56f8d5bSubjects, GetBlogArticlesByIdResponse200Content};
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class GetBlogArticlesByIdResponse200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public BlogArticleSnippet94f56f8d5bSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetBlogArticlesByIdResponse200Content $content;

    public GetBlogArticlesByIdResponse200Image $image;
}

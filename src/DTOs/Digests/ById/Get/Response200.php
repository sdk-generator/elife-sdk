<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Digests\ById\Get;

use \ElifeSDK\Collections\{
    DigestSnippetC2a7584977Subjects, GetDigestsByIdResponse200Content, GetDigestsByIdResponse200RelatedContent
};
use \ElifeSDK\DTOs\DigestSnippetC2a7584977\Image;
use \ElifeSDK\Enums\Digests\ById\Get\Response200Stage;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true},"relatedContent":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public Response200Stage $stage;

    public DigestSnippetC2a7584977Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetDigestsByIdResponse200Content $content;

    #[Required, Items(min: 1)]
    public GetDigestsByIdResponse200RelatedContent $relatedContent;
}

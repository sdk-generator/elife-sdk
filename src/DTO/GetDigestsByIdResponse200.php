<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{
    DigestSnippetC2a7584977Subjects, GetDigestsByIdResponse200Content, GetDigestsByIdResponse200RelatedContent
};
use \ElifeSDK\Enums\Stage;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true},"relatedContent":{"uniqueItems":true}}}')]
final class GetDigestsByIdResponse200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public DigestSnippetC2a7584977Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public Stage $stage;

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

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Digests\ById;

use \ElifeSDK\Collections\{
    DigestSnippetC2a7584977Subjects, PutDigestsByIdBodyContent, PutDigestsByIdBodyRelatedContent
};
use \ElifeSDK\DTOs\DigestSnippetC2a7584977\Image;
use \ElifeSDK\Enums\Digests\ById\PutStage;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true},"relatedContent":{"uniqueItems":true}}}')]
final class Put extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public PutStage $stage;

    public DigestSnippetC2a7584977Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public PutDigestsByIdBodyContent $content;

    #[Required, Items(min: 1)]
    public PutDigestsByIdBodyRelatedContent $relatedContent;
}

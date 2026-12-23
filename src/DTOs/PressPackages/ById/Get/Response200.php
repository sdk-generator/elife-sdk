<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PressPackages\ById\Get;

use \ElifeSDK\Collections\{
    GetPressPackagesByIdResponse200About, GetPressPackagesByIdResponse200Content,
    GetPressPackagesByIdResponse200MediaContacts, GetPressPackagesByIdResponse200RelatedContent,
    PressPackageSnippetEfb6144854Subjects
};
use \ElifeSDK\DTOs\PressPackages\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true},"relatedContent":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public PressPackageSnippetEfb6144854Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Items(min: 1)]
    public GetPressPackagesByIdResponse200About $about;

    #[Required, Items(min: 1)]
    public GetPressPackagesByIdResponse200Content $content;

    public Image $image;

    public GetPressPackagesByIdResponse200MediaContacts $mediaContacts;

    public GetPressPackagesByIdResponse200RelatedContent $relatedContent;
}

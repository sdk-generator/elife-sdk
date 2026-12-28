<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PressPackages\ById\Get;

use \ElifeSDK\Collections\{ParagraphArray, SubjectSnippetArray};
use \ElifeSDK\Collections\PressPackages\ById\Get\Response200\{Content, MediaContacts, RelatedContent};
use \ElifeSDK\DTOs\PressPackages\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    public SubjectSnippetArray $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Length(min: 1)]
    public ParagraphArray $about;

    #[Required, Length(min: 1)]
    public Content $content;

    public Image $image;

    public MediaContacts $mediaContacts;

    public RelatedContent $relatedContent;
}

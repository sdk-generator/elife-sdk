<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\BlogArticles\ById\Get;

use \ElifeSDK\Collections\SubjectSnippetArray;
use \ElifeSDK\Collections\BlogArticles\ById\Get\Response200\Content;
use \ElifeSDK\DTOs\BlogArticles\ById\Get\Response200\Image;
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

    #[Required, Length(min: 1)]
    public Content $content;

    public Image $image;
}

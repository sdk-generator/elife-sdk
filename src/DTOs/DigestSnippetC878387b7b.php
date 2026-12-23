<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\DigestSnippetC878387b7bSubjects;
use \ElifeSDK\DTOs\DigestSnippetC878387b7b\Image;
use \ElifeSDK\Enums\DigestSnippetC878387b7bStage;
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class DigestSnippetC878387b7b extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public DigestSnippetC878387b7bStage $stage;

    public DigestSnippetC878387b7bSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

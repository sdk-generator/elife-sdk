<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\DigestSnippetC878387b7bSubjects;
use \ElifeSDK\Enums\{Stage, Type10};
use \SDKRuntime\Attributes\{Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"subjects":{"uniqueItems":true}}}')]
final class GetHighlightsByListCurrentResponse200ItemsItemItemOption5 extends DTO
{
    public Type10 $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public DigestSnippetC878387b7bImage $image;

    public string $impactStatement;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public Stage $stage;

    public DigestSnippetC878387b7bSubjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

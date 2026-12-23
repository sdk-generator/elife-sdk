<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\Type11;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetHighlightsByListCurrentResponse200ItemsItemItemOption7 extends DTO
{
    public Type11 $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public InterviewSnippetCommonPropertiesC2846d0fa8Image $image;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Required]
    public Person7cf5c223c9 $interviewee;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

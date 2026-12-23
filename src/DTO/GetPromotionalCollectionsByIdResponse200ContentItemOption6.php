<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\Type11;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetPromotionalCollectionsByIdResponse200ContentItemOption6 extends DTO
{
    public Type11 $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public InterviewSnippetCommonPropertiesF9a6c4d4fbImage $image;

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

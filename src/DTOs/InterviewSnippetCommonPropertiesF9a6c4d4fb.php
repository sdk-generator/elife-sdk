<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\DTOs\InterviewSnippetCommonPropertiesF9a6c4d4fb\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InterviewSnippetCommonPropertiesF9a6c4d4fb extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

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

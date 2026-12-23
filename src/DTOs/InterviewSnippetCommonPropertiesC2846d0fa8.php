<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\DTOs\InterviewSnippetCommonPropertiesC2846d0fa8\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InterviewSnippetCommonPropertiesC2846d0fa8 extends DTO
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

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Community\Get\Response200\Items\Item;

use \ElifeSDK\DTOs\Person7cf5c223c9;
use \ElifeSDK\DTOs\InterviewSnippetCommonPropertiesC2846d0fa8\Image;
use \ElifeSDK\Enums\Community\Get\Response200\Items\Item\Option6Type;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option6 extends DTO
{
    public Option6Type $type;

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

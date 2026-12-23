<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Covers\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\DTOs\Person7cf5c223c9;
use \ElifeSDK\DTOs\InterviewSnippetCommonPropertiesC2846d0fa8\Image;
use \ElifeSDK\Enums\Covers\Current\Get\Response200\Items\Item\Item\Option5Type;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option5 extends DTO
{
    public Option5Type $type;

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

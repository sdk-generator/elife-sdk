<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Interviews\ById\Get;

use \ElifeSDK\Collections\Interviews\ById\Get\Response200\Content;
use \ElifeSDK\DTOs\Interviews\ById\Get\Response200\{Image, Interviewee};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public Image $image;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Required]
    public Interviewee $interviewee;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Length(min: 1)]
    public Content $content;
}

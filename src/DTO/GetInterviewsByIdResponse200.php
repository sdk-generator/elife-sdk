<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetInterviewsByIdResponse200Content;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetInterviewsByIdResponse200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public GetInterviewsByIdResponse200Image $image;

    #[Length(min: 1)]
    public string $impactStatement;

    #[Required]
    public GetInterviewsByIdResponse200Interviewee $interviewee;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetInterviewsByIdResponse200Content $content;
}

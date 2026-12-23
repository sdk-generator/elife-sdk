<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\JobAdverts\ById\Get;

use \ElifeSDK\Collections\GetJobAdvertsByIdResponse200Content;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $closingDate;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Length(min: 1)]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetJobAdvertsByIdResponse200Content $content;
}

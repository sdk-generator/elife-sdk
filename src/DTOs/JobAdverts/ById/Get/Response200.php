<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\JobAdverts\ById\Get;

use \ElifeSDK\Collections\JobAdverts\ById\Get\Response200\Content;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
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

    #[Required, Length(min: 1)]
    public Content $content;
}

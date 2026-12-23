<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Events\ById\Get;

use \ElifeSDK\Collections\GetEventsByIdResponse200Content;
use \ElifeSDK\DTOs\Events\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"oneOf":[{"required":["content"],"not":{"required":["uri"]}},{"required":["uri"],"not":{"required":["content"]}}]}]}')]
final class Response200 extends DTO
{
    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $ends;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $starts;

    #[Pattern('^[A-Za-z]+(/[A-Za-z_-]+)+$')]
    public string $timezone;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    public string $uri;

    #[Items(min: 1)]
    public GetEventsByIdResponse200Content $content;

    public Image $image;
}

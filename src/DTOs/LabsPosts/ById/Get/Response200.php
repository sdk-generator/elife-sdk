<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\LabsPosts\ById\Get;

use \ElifeSDK\Collections\GetLabsPostsByIdResponse200Content;
use \ElifeSDK\DTOs\LabsPosts\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    #[Required, Items(min: 1)]
    public GetLabsPostsByIdResponse200Content $content;
}

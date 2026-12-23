<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Subjects\ById\Get;

use \ElifeSDK\Collections\GetSubjectsByIdResponse200AimsAndScope;
use \ElifeSDK\DTOs\Subjects\ById\Get\Response200\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    public GetSubjectsByIdResponse200AimsAndScope $aimsAndScope;

    #[Required]
    public Image $image;

    #[Required]
    public string $impactStatement;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\GetSubjectsByIdResponse200AimsAndScope;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetSubjectsByIdResponse200 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    public GetSubjectsByIdResponse200AimsAndScope $aimsAndScope;

    #[Required]
    public GetSubjectsByIdResponse200Image $image;

    #[Required]
    public string $impactStatement;
}

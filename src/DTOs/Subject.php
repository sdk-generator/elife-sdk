<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\SubjectAimsAndScope;
use \ElifeSDK\DTOs\Subject\Image;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Subject extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    public SubjectAimsAndScope $aimsAndScope;

    #[Required]
    public Image $image;

    #[Required]
    public string $impactStatement;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\{Strings, SubjectSnippetArray};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ResearchDetails extends DTO
{
    #[Required, Length(min: 1)]
    public SubjectSnippetArray $expertises;

    #[Required]
    public Strings $focuses;

    public Strings $organisms;
}

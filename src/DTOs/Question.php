<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\ParagraphArray;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Question extends DTO
{
    #[Required, Length(min: 1)]
    public ParagraphArray $answer;

    #[Required, Length(min: 1)]
    public string $question;

    #[Wire('type')]
    public const string TYPE = 'question';
}

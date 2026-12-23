<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\QuestionF6df16d23bAnswer;
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class QuestionF6df16d23b extends DTO
{
    #[Required, Items(min: 1)]
    public QuestionF6df16d23bAnswer $answer;

    #[Required, Length(min: 1)]
    public string $question;

    #[Wire('type')]
    public const string TYPE = 'question';
}

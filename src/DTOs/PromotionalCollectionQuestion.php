<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\PromotionalCollectionQuestion\Answer;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionQuestion extends DTO
{
    #[Required, Length(min: 1)]
    public Answer $answer;

    #[Required, Length(min: 1)]
    public string $question;

    #[Wire('type')]
    public const string TYPE = 'question';
}

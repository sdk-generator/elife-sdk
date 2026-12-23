<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Question26e1e21654Answer;
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Question26e1e21654 extends DTO
{
    #[Required, Items(min: 1)]
    public Question26e1e21654Answer $answer;

    #[Required, Length(min: 1)]
    public string $question;

    #[Wire('type')]
    public const string TYPE = 'question';
}

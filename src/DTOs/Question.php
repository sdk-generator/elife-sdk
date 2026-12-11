<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Question
 */
final class Question extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'answer',
        'question',
        'type',
    ];

    protected const array VALIDATION = [
        'answer' => [
            'minItems' => 1,
        ],
        'question' => [
            'minLength' => 1,
        ],
    ];

    public \ElifeSDK\Collections\ParagraphArray $answer {
        set {
            $this->assigning('answer', $value);
            $this->answer = $value;
        }
    }
    public string $question {
        set {
            $this->assigning('question', $value);
            $this->question = $value;
        }
    }
    public \ElifeSDK\Enums\Type\QuestionEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'answer' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->answer = new \ElifeSDK\Collections\ParagraphArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'question' => is_string($value) ? $this->question = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\QuestionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

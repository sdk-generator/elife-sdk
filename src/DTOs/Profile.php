<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Profile
 */
final class Profile extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'content',
        'image',
        'type',
    ];

    protected const array VALIDATION = [
        'content' => [
            'minItems' => 1,
        ],
    ];

    public \ElifeSDK\Collections\ParagraphArray $content {
        set {
            $this->assigning('content', $value);
            $this->content = $value;
        }
    }
    public \ElifeSDK\DTOs\IIIFImage $image;
    public \ElifeSDK\Enums\Type\ProfileEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'content' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->content = new \ElifeSDK\Collections\ParagraphArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\ProfileEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

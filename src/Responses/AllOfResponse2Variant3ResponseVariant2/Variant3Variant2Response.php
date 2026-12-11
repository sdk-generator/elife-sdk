<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2;

final class Variant3Variant2Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'image',
        'published',
        'selectedCurator',
        'title',
    ];

    public string $id;
    public \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2\AllOfResponse2Variant3ResponseVariant2ImageResponse $image;
    /**
     * Description of the collection
     */
    public string $impactStatement;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2\SelectedCuratorResponse $selectedCurator;
    /**
     * Collection subjects
     */
    public \ElifeSDK\Collections\SubjectSnippetArray $subjects;
    /**
     * Title
     */
    public string $title;
    public \ElifeSDK\Enums\Type\Variant3ResponseVariant2Enum $type;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $updated;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'selectedCurator' => $value instanceof \stdClass ? $this->selectedCurator = new \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2\SelectedCuratorResponse($value) : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\SubjectSnippetArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\Variant3ResponseVariant2Enum::from($value) : parent::assignMember($name, $value),
            'updated' => is_string($value) ? $this->updated = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

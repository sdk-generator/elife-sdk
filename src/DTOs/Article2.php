<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Article
 */
final class Article2 extends \ElifeSDK\DTOs\Article\Snippet2
{
    public const array REQUIRED_FIELDS = [
        'copyright',
        'doi',
        'elocationId',
        'id',
        'stage',
        'title',
        'type',
        'version',
        'volume',
    ];

    protected const array MODEL_VALIDATION = [
        'jsonSchema' => '{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}}',
    ];

    protected const array VALIDATION = [
        'authorLine' => [
            'minLength' => 1,
        ],
        'authors' => [
            'minItems' => 1,
            'jsonSchema' => '{"items":{"schema":true,"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}}',
        ],
        'elocationId' => [
            'minLength' => 1,
        ],
        'ethics' => [
            'minItems' => 1,
        ],
        'image' => [
            'jsonSchema' => '{"anyOf":[{"required":["thumbnail"]},{"required":["social"]}]}',
        ],
        'issue' => [
            'minimum' => 1,
        ],
        'researchOrganisms' => [
            'uniqueItems' => true,
        ],
        'subjects' => [
            'uniqueItems' => true,
        ],
        'title' => [
            'minLength' => 1,
        ],
        'titlePrefix' => [
            'minLength' => 1,
        ],
        'version' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minimum' => 1,
        ],
    ];

    public \ElifeSDK\DTOs\AbstractDTO $abstract;
    public \ElifeSDK\Collections\Asset\File3Array $additionalFiles;
    /**
     * @var list<mixed>
     */
    public array $authors;
    public \ElifeSDK\DTOs\Article2\CopyrightDTO $copyright;
    public \ElifeSDK\DTOs\Article2\DataSetsDTO $dataSets;
    public \ElifeSDK\Collections\ParagraphArray $ethics {
        set {
            $this->assigning('ethics', $value);
            $this->ethics = $value;
        }
    }
    public \ElifeSDK\DTOs\Funding2 $funding;
    public int $issue {
        set {
            $this->assigning('issue', $value);
            $this->issue = $value;
        }
    }
    public \ElifeSDK\Collections\ReviewerArray $reviewers;
    /**
     * Format: uri
     */
    public string $xml;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'abstract' => $value instanceof \stdClass ? $this->abstract = new \ElifeSDK\DTOs\AbstractDTO($value) : parent::assignMember($name, $value),
            'ethics' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->ethics = new \ElifeSDK\Collections\ParagraphArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'funding' => $value instanceof \stdClass ? $this->funding = new \ElifeSDK\DTOs\Funding2($value) : parent::assignMember($name, $value),
            'issue' => is_int($value) ? $this->issue = $value : parent::assignMember($name, $value),
            'xml' => is_string($value) ? $this->xml = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

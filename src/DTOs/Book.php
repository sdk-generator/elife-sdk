<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class Book extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'bookTitle',
        'publisher',
    ];

    protected const array VALIDATION = [
        'authors' => [
            'minItems' => 1,
            'jsonSchema' => '{"items":{"schema":true,"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}}',
        ],
        'bookTitle' => [
            'minLength' => 1,
        ],
        'edition' => [
            'minLength' => 1,
        ],
        'editors' => [
            'minItems' => 1,
            'jsonSchema' => '{"items":{"schema":true,"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}}',
        ],
        'pmid' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minLength' => 1,
        ],
    ];

    /**
     * @var list<mixed>
     */
    public array $authors;
    /**
     * If there are more authors.
     */
    public bool $authorsEtAl;
    public string $bookTitle {
        set {
            $this->assigning('bookTitle', $value);
            $this->bookTitle = $value;
        }
    }
    public string $doi;
    public string $edition {
        set {
            $this->assigning('edition', $value);
            $this->edition = $value;
        }
    }
    /**
     * @var list<mixed>
     */
    public array $editors;
    /**
     * If there are more editors.
     */
    public bool $editorsEtAl;
    /**
     * International Standard Book Number.
     *
     */
    public string $isbn;
    /**
     * PubMed identifier.
     *
     */
    public int $pmid {
        set {
            $this->assigning('pmid', $value);
            $this->pmid = $value;
        }
    }
    public \ElifeSDK\DTOs\Place $publisher;
    public string $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'bookTitle' => is_string($value) ? $this->bookTitle = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'edition' => is_string($value) ? $this->edition = $value : parent::assignMember($name, $value),
            'editorsEtAl' => is_bool($value) ? $this->editorsEtAl = $value : parent::assignMember($name, $value),
            'isbn' => is_string($value) ? $this->isbn = $value : parent::assignMember($name, $value),
            'pmid' => is_int($value) ? $this->pmid = $value : parent::assignMember($name, $value),
            'publisher' => $value instanceof \stdClass ? $this->publisher = new \ElifeSDK\DTOs\Place($value) : parent::assignMember($name, $value),
            'volume' => is_string($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

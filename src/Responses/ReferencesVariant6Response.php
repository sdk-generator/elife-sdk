<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ReferencesVariant6Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'articleTitle',
        'authors',
        'date',
        'id',
        'journal',
        'type',
    ];

    protected const array VALIDATION = [
        'articleTitle' => [
            'minLength' => 1,
        ],
        'authors' => [
            'minItems' => 1,
            'jsonSchema' => '{"items":{"schema":true,"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}}',
        ],
        'discriminator' => [
            'pattern' => '^[a-z]+$',
        ],
        'journal' => [
            'minLength' => 1,
        ],
        'pmid' => [
            'minimum' => 1,
        ],
        'volume' => [
            'minLength' => 1,
        ],
    ];

    public string $articleTitle {
        set {
            $this->assigning('articleTitle', $value);
            $this->articleTitle = $value;
        }
    }
    /**
     * @var list<mixed>
     */
    public array $authors;
    /**
     * If there are more authors.
     */
    public bool $authorsEtAl;
    /**
     * A date, where the month and/or day may not be known/available.
     *
     * For example:
     *   - 2016
     *   - 2016-09
     *   - 2016-09-16
     *
     */
    public string $date;
    /**
     * If the first author of a reference has two or more references published in the same year in the same
     * list, this property will be a letter (starting at 'a') that can be used to distinguish between them.
     *
     * For example, 'John Smith, 2016a' and 'John Smith, 2016b' would refer to two references, one with the
     * year discriminator 'a' and a second with 'b'.
     *
     */
    public string $discriminator {
        set {
            $this->assigning('discriminator', $value);
            $this->discriminator = $value;
        }
    }
    public string $doi;
    public string $id;
    public string $journal {
        set {
            $this->assigning('journal', $value);
            $this->journal = $value;
        }
    }
    public \ElifeSDK\DTOs\OneOfPages $pages;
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
    public \ElifeSDK\Enums\Type\ReferencesResponseVariant6Enum $type;
    public string $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'articleTitle' => is_string($value) ? $this->articleTitle = $value : parent::assignMember($name, $value),
            'authorsEtAl' => is_bool($value) ? $this->authorsEtAl = $value : parent::assignMember($name, $value),
            'date' => is_string($value) ? $this->date = $value : parent::assignMember($name, $value),
            'discriminator' => is_string($value) ? $this->discriminator = $value : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'journal' => is_string($value) ? $this->journal = $value : parent::assignMember($name, $value),
            'pmid' => is_int($value) ? $this->pmid = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\ReferencesResponseVariant6Enum::from($value) : parent::assignMember($name, $value),
            'volume' => is_string($value) ? $this->volume = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

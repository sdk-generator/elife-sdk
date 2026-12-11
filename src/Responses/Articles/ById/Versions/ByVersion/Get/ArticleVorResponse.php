<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get;

/**
 * Article VoR
 */
final class ArticleVorResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'body',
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
        'jsonSchema' => '{"allOf":[{"dependentRequired":{"authorLine":["authors"],"authors":["authorLine"]}},{"anyOf":[{"dependentRequired":{"authorResponse":["decisionLetter"]}},{"dependentRequired":{"authorResponse":["editorEvaluation"]}},{"dependentRequired":{"authorResponse":["elifeAssessment"]}},{"dependentRequired":{"authorResponse":["publicReviews"]}},{"dependentRequired":{"authorResponse":["recommendationsForAuthors"]}}]}]}',
    ];

    protected const array VALIDATION = [
        'acknowledgements' => [
            'minItems' => 1,
        ],
        'authorLine' => [
            'minLength' => 1,
        ],
        'authors' => [
            'minItems' => 1,
            'jsonSchema' => '{"items":{"schema":true,"type":"object","required":["type"],"oneOf":[{"properties":{"type":{"type":"string","enum":["on-behalf-of"]}},"required":["onBehalfOf"]},{"allOf":[{"properties":{"additionalInformation":{"type":"array","items":{"type":"string","minLength":1}},"affiliations":{"type":"array","items":{"type":"object","properties":{"name":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"address":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}},"required":["name"]}},"competingInterests":{"type":"string","minLength":1},"contribution":{"type":"string","minLength":1},"emailAddresses":{"type":"array","items":{"type":"string","format":"email"}},"equalContributionGroups":{"type":"array","items":{"type":"integer","minimum":1}},"phoneNumbers":{"type":"array","items":{"type":"string","pattern":"^\\\\+[0-9]{8,15}(;ext=[0-9]+)?$"}},"postalAddresses":{"type":"array","items":{"type":"object","properties":{"formatted":{"type":"array","items":{"type":"string","minLength":1},"minItems":1},"components":{"type":"object","properties":{"streetAddress":{"type":"array","items":{"type":"string","minLength":1}},"locality":{"type":"array","items":{"type":"string","minLength":1}},"area":{"type":"array","items":{"type":"string","minLength":1}},"country":{"type":"string","minLength":1},"postalCode":{"type":"string","minLength":1}},"minProperties":1}},"required":["formatted","components"]}}}},{"oneOf":[{"allOf":[{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},{"properties":{"type":{"type":"string","enum":["person"]},"biography":{"type":"array","items":{"type":"object","properties":{"type":{"type":"string","enum":["paragraph"]},"text":{"type":"string"}},"required":["type","text"]}},"deceased":{"type":"boolean"},"role":{"type":"string","minLength":1}}}]},{"allOf":[{"properties":{"type":{"type":"string","enum":["group"]},"name":{"type":"string","minLength":1}},"required":["name"]},{"anyOf":[{"not":{"required":["groups","people"]}},{"properties":{"people":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2}},"required":["people"],"not":{"required":["groups"]}},{"properties":{"groups":{"type":"object","additionalProperties":{"type":"array","items":{"type":"object","properties":{"name":{"type":"object","properties":{"preferred":{"type":"string","minLength":1},"index":{}},"required":["preferred","index"]},"orcid":{"type":"string","pattern":"^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$"}},"required":["name"]},"minItems":2},"minProperties":2}},"required":["groups"],"not":{"required":["people"]}}]}]}]}]}]}}',
        ],
        'body' => [
            'minItems' => 1,
            'jsonSchema' => '{"allOf":[{"items":{"required":["id"]}},{"items":{"required":["id"]}}]}',
        ],
        'curationLabels' => [
            'uniqueItems' => true,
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
        'impactStatement' => [
            'minLength' => 1,
        ],
        'issue' => [
            'minimum' => 1,
        ],
        'publicReviews' => [
            'minItems' => 1,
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

    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseAbstractResponse $abstract;
    public \ElifeSDK\Collections\OneOfAcknowledgementsArray $acknowledgements {
        set {
            $this->assigning('acknowledgements', $value);
            $this->acknowledgements = $value;
        }
    }
    public \ElifeSDK\Collections\Asset\FileArray $additionalFiles;
    public \ElifeSDK\Collections\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseAppendicesResponseArray $appendices;
    /**
     * For example:
     *   - Ian T Baldwin
     *   - Randy Schekman, Mark Patterson
     *   - Lee R Berger et al.
     *
     */
    public string $authorLine {
        set {
            $this->assigning('authorLine', $value);
            $this->authorLine = $value;
        }
    }
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseAuthorResponse $authorResponse;
    /**
     * @var list<mixed>
     */
    public array $authors;
    public \ElifeSDK\Collections\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseBodyResponseArray $body {
        set {
            $this->assigning('body', $value);
            $this->body = $value;
        }
    }
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseCopyrightResponse $copyright;
    public \ElifeSDK\Collections\StringMinLength1Array $curationLabels {
        set {
            $this->assigning('curationLabels', $value);
            $this->curationLabels = $value;
        }
    }
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\DataSetsResponse $dataSets;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\DecisionLetterResponse $decisionLetter;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseDigestResponse $digest;
    public string $doi;
    public string $doiVersion;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\EditorEvaluationResponse $editorEvaluation;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\ElifeAssessmentResponse $elifeAssessment;
    public string $elocationId {
        set {
            $this->assigning('elocationId', $value);
            $this->elocationId = $value;
        }
    }
    public \ElifeSDK\Collections\ParagraphArray $ethics {
        set {
            $this->assigning('ethics', $value);
            $this->ethics = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $figuresPdf;
    public \ElifeSDK\DTOs\Funding2 $funding;
    public string $id;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseImageResponse $image {
        set {
            $this->assigning('image', $value);
            $this->image = $value;
        }
    }
    public string $impactStatement {
        set {
            $this->assigning('impactStatement', $value);
            $this->impactStatement = $value;
        }
    }
    public int $issue {
        set {
            $this->assigning('issue', $value);
            $this->issue = $value;
        }
    }
    public \ElifeSDK\Collections\StringMinLength1Array $keywords;
    /**
     * Format: uri
     */
    public string $pdf;
    public \ElifeSDK\Collections\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\PublicReviewsResponseArray $publicReviews {
        set {
            $this->assigning('publicReviews', $value);
            $this->publicReviews = $value;
        }
    }
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $published;
    public \ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\ForAuthorsResponse $recommendationsForAuthors;
    public \ElifeSDK\Collections\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse\AllOfArticleVorResponseReferencesResponseArray $references;
    public \ElifeSDK\Collections\StringMinLength1Array $researchOrganisms {
        set {
            $this->assigning('researchOrganisms', $value);
            $this->researchOrganisms = $value;
        }
    }
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $reviewedDate;
    public \ElifeSDK\Collections\ReviewerArray $reviewers;
    public \ElifeSDK\Enums\StageEnum $stage;
    public \ElifeSDK\Enums\Status\RSnippetEnum $status;
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $statusDate;
    public \ElifeSDK\Collections\SubjectSnippetArray $subjects {
        set {
            $this->assigning('subjects', $value);
            $this->subjects = $value;
        }
    }
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    public string $titlePrefix {
        set {
            $this->assigning('titlePrefix', $value);
            $this->titlePrefix = $value;
        }
    }
    public \ElifeSDK\Enums\Type\ArticleSnippetEnum $type;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }
    /**
     * Date and time this article was first published.
     * Not present if 'stage' is 'preview' and version is '1'.
     *
     * Format: date-time
     */
    public string $versionDate;
    public int $volume {
        set {
            $this->assigning('volume', $value);
            $this->volume = $value;
        }
    }
    /**
     * Format: uri
     */
    public string $xml;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorLine' => is_string($value) ? $this->authorLine = $value : parent::assignMember($name, $value),
            'curationLabels' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->curationLabels = $list : parent::assignMember($name, $value),
            'doi' => is_string($value) ? $this->doi = $value : parent::assignMember($name, $value),
            'doiVersion' => is_string($value) ? $this->doiVersion = $value : parent::assignMember($name, $value),
            'elocationId' => is_string($value) ? $this->elocationId = $value : parent::assignMember($name, $value),
            'ethics' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->ethics = new \ElifeSDK\Collections\ParagraphArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\Paragraph::class)) : parent::assignMember($name, $value),
            'figuresPdf' => is_string($value) ? $this->figuresPdf = $value : parent::assignMember($name, $value),
            'funding' => $value instanceof \stdClass ? $this->funding = new \ElifeSDK\DTOs\Funding2($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'impactStatement' => is_string($value) ? $this->impactStatement = $value : parent::assignMember($name, $value),
            'issue' => is_int($value) ? $this->issue = $value : parent::assignMember($name, $value),
            'keywords' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->keywords = $list : parent::assignMember($name, $value),
            'pdf' => is_string($value) ? $this->pdf = $value : parent::assignMember($name, $value),
            'published' => is_string($value) ? $this->published = $value : parent::assignMember($name, $value),
            'researchOrganisms' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \ElifeSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->researchOrganisms = $list : parent::assignMember($name, $value),
            'reviewedDate' => is_string($value) ? $this->reviewedDate = $value : parent::assignMember($name, $value),
            'stage' => is_string($value) ? $this->stage = \ElifeSDK\Enums\StageEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \ElifeSDK\Enums\Status\RSnippetEnum::from($value) : parent::assignMember($name, $value),
            'statusDate' => is_string($value) ? $this->statusDate = $value : parent::assignMember($name, $value),
            'subjects' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subjects = new \ElifeSDK\Collections\SubjectSnippetArray(\SDKGenerator\Runtime\Hydrator::models($value, \ElifeSDK\DTOs\SubjectSnippet::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'titlePrefix' => is_string($value) ? $this->titlePrefix = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \ElifeSDK\Enums\Type\ArticleSnippetEnum::from($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            'versionDate' => is_string($value) ? $this->versionDate = $value : parent::assignMember($name, $value),
            'volume' => is_int($value) ? $this->volume = $value : parent::assignMember($name, $value),
            'xml' => is_string($value) ? $this->xml = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'for',
    ];

    protected const array SERIALIZATION = [
        'elifeAssessmentSignificance[]' => 'multi',
        'elifeAssessmentStrength[]' => 'multi',
        'subject[]' => 'multi',
        'type[]' => 'multi',
    ];

    protected const array VALIDATION = [
        'elifeAssessmentSignificance' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'fundamental',
                        'important',
                        'landmark',
                        'not-applicable',
                        'not-assigned',
                        'useful',
                        'valuable',
                    ],
                ],
            ],
        ],
        'elifeAssessmentStrength' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'compelling',
                        'convincing',
                        'exceptional',
                        'inadequate',
                        'incomplete',
                        'not-applicable',
                        'not-assigned',
                        'solid',
                    ],
                ],
            ],
        ],
        'page' => [
            'minimum' => 1,
        ],
        'perPage' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
        'subject' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'type' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'blog-article',
                        'collection',
                        'correction',
                        'editorial',
                        'expression-concern',
                        'feature',
                        'insight',
                        'interview',
                        'labs-post',
                        'podcast-episode',
                        'registered-report',
                        'replication-study',
                        'research-advance',
                        'research-article',
                        'research-communication',
                        'retraction',
                        'review-article',
                        'reviewed-preprint',
                        'scientific-correspondence',
                        'short-report',
                        'tools-resources',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('elifeAssessmentSignificance[]')]
    public ?array $elifeAssessmentSignificance;
    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('elifeAssessmentStrength[]')]
    public ?array $elifeAssessmentStrength;
    #[\SDKGenerator\Runtime\Wire('end-date')]
    public ?string $endDate;
    public string $for;
    public ?\ElifeSDK\Enums\OrderEnum $order;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    #[\SDKGenerator\Runtime\Wire('per-page')]
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }
    public ?\ElifeSDK\Enums\Sort\SearchEnum $sort;
    #[\SDKGenerator\Runtime\Wire('start-date')]
    public ?string $startDate;
    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('subject[]')]
    public ?array $subject;
    /** @var list<string>|null */
    #[\SDKGenerator\Runtime\Wire('type[]')]
    public ?array $type;
    #[\SDKGenerator\Runtime\Wire('use-date')]
    public ?\ElifeSDK\Enums\UseDate\CoversEnum $useDate;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentSignificance
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentStrength
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $subject
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(string $for, array|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentSignificance = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentStrength = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\OrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Sort\SearchEnum|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startDate = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $subject = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\UseDate\CoversEnum|null|\SDKGenerator\Runtime\Omitted $useDate = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($elifeAssessmentSignificance !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->elifeAssessmentSignificance = $elifeAssessmentSignificance;
        }
        if ($elifeAssessmentStrength !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->elifeAssessmentStrength = $elifeAssessmentStrength;
        }
        if ($endDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endDate = $endDate;
        }
        $this->for = $for;
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($startDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startDate = $startDate;
        }
        if ($subject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subject = $subject;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        if ($useDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useDate = $useDate;
        }
        $this->validateLevel('request');
    }
}

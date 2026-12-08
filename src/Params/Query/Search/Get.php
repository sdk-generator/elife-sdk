<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Search;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'for_',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'elifeAssessmentSignificance[]' => 'elifeAssessmentSignificance',
            'elifeAssessmentStrength[]' => 'elifeAssessmentStrength',
            'end-date' => 'endDate',
            'for' => 'for_',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'sort' => 'sort',
            'start-date' => 'startDate',
            'subject[]' => 'subject',
            'type[]' => 'type',
            'use-date' => 'useDate',
        ],
    ];

    protected const array SERIALIZATION = [
        'elifeAssessmentSignificance[]' => 'multi',
        'elifeAssessmentStrength[]' => 'multi',
        'subject[]' => 'multi',
        'type[]' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'elifeAssessmentSignificance[]' => 'elifeAssessmentSignificance',
        'elifeAssessmentStrength[]' => 'elifeAssessmentStrength',
        'end-date' => 'endDate',
        'for' => 'for_',
        'per-page' => 'perPage',
        'start-date' => 'startDate',
        'subject[]' => 'subject',
        'type[]' => 'type',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'elifeAssessmentSignificance' => 'elifeAssessmentSignificance[]',
        'elifeAssessmentStrength' => 'elifeAssessmentStrength[]',
        'endDate' => 'end-date',
        'for_' => 'for',
        'perPage' => 'per-page',
        'startDate' => 'start-date',
        'subject' => 'subject[]',
        'type' => 'type[]',
        'useDate' => 'use-date',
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
    public ?array $elifeAssessmentSignificance;
    /** @var list<string>|null */
    public ?array $elifeAssessmentStrength;
    public ?string $endDate;
    public string $for_;
    public ?\ElifeSDK\Enums\Search\Get\Query\QueryOrderEnum $order;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $perPage {
        set {
            $this->assigning('perPage', $value);
            $this->perPage = $value;
        }
    }
    public ?\ElifeSDK\Enums\Search\Get\Query\QuerySortEnum $sort;
    public ?string $startDate;
    /** @var list<string>|null */
    public ?array $subject;
    /** @var list<string>|null */
    public ?array $type;
    public ?\ElifeSDK\Enums\Search\Get\Query\UseDateEnum $useDate;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentSignificance
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentStrength
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $subject
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(string $for_, array|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentSignificance = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $elifeAssessmentStrength = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Search\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Search\Get\Query\QuerySortEnum|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startDate = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $subject = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Search\Get\Query\UseDateEnum|null|\SDKGenerator\Runtime\Omitted $useDate = \SDKGenerator\Runtime\Omitted::Value)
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
        $this->for_ = $for_;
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

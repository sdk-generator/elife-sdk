<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\PromotionalCollections;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'containing[]' => 'containing',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'subject[]' => 'subject',
        ],
    ];

    protected const array SERIALIZATION = [
        'containing[]' => 'multi',
        'subject[]' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'containing[]' => 'containing',
        'per-page' => 'perPage',
        'subject[]' => 'subject',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'containing' => 'containing[]',
        'perPage' => 'per-page',
        'subject' => 'subject[]',
    ];

    protected const array VALIDATION = [
        'containing' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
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
    ];

    /** @var list<string>|null */
    public ?array $containing;
    public ?\ElifeSDK\Enums\PromotionalCollections\Get\Query\QueryOrderEnum $order;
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
    /** @var list<string>|null */
    public ?array $subject;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $containing
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $subject
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $containing = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\PromotionalCollections\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $subject = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($containing !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->containing = $containing;
        }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        if ($subject !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subject = $subject;
        }
        $this->validateLevel('request');
    }
}

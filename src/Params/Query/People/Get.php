<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\People;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'subject[]' => 'subject',
            'type[]' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'subject[]' => 'multi',
        'type[]' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
        'subject[]' => 'subject',
        'type[]' => 'type',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
        'subject' => 'subject[]',
        'type' => 'type[]',
    ];

    protected const array VALIDATION = [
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
                'rules' => [],
            ],
        ],
    ];

    public ?\ElifeSDK\Enums\People\Get\Query\QueryOrderEnum $order;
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
    /** @var list<string>|null */
    public ?array $type;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $subject
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $type
     */
    public function __construct(\ElifeSDK\Enums\People\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $subject = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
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
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Metrics\ByType\ById\ByMetric;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'by' => 'by',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 1,
        ],
        'perPage' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
    ];

    public ?\ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Query\QueryByEnum $by;
    public ?\ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Query\QueryOrderEnum $order;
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

    public function __construct(\ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Query\QueryByEnum|null|\SDKGenerator\Runtime\Omitted $by = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->by = $by;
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
        $this->validateLevel('request');
    }
}

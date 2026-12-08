<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Annotations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'access',
        'by',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'access' => 'access',
            'by' => 'by',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'use-date' => 'useDate',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'per-page' => 'perPage',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'perPage' => 'per-page',
        'useDate' => 'use-date',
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

    public \ElifeSDK\Enums\Annotations\Get\Query\QueryAccessEnum $access;
    public string $by;
    public ?\ElifeSDK\Enums\Annotations\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\Annotations\Get\Query\UseDateEnum $useDate;

    public function __construct(\ElifeSDK\Enums\Annotations\Get\Query\QueryAccessEnum $access, string $by, \ElifeSDK\Enums\Annotations\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Annotations\Get\Query\UseDateEnum|null|\SDKGenerator\Runtime\Omitted $useDate = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->access = $access;
        $this->by = $by;
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->order = $order;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($perPage !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->perPage = $perPage;
        }
        if ($useDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useDate = $useDate;
        }
        $this->validateLevel('request');
    }
}

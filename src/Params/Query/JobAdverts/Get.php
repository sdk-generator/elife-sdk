<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\JobAdverts;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'show' => 'show',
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

    public ?\ElifeSDK\Enums\JobAdverts\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\JobAdverts\Get\Query\QueryShowEnum $show;

    public function __construct(\ElifeSDK\Enums\JobAdverts\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\JobAdverts\Get\Query\QueryShowEnum|null|\SDKGenerator\Runtime\Omitted $show = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($show !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->show = $show;
        }
        $this->validateLevel('request');
    }
}

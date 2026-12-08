<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Covers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'end-date' => 'endDate',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
            'sort' => 'sort',
            'start-date' => 'startDate',
            'use-date' => 'useDate',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'end-date' => 'endDate',
        'per-page' => 'perPage',
        'start-date' => 'startDate',
        'use-date' => 'useDate',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'endDate' => 'end-date',
        'perPage' => 'per-page',
        'startDate' => 'start-date',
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

    public ?string $endDate;
    public ?\ElifeSDK\Enums\Covers\Get\Query\QueryOrderEnum $order;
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
    public ?\ElifeSDK\Enums\Covers\Get\Query\QuerySortEnum $sort;
    public ?string $startDate;
    public ?\ElifeSDK\Enums\Covers\Get\Query\UseDateEnum $useDate;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $endDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Covers\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Covers\Get\Query\QuerySortEnum|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Covers\Get\Query\UseDateEnum|null|\SDKGenerator\Runtime\Omitted $useDate = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($endDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endDate = $endDate;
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
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        if ($startDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startDate = $startDate;
        }
        if ($useDate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useDate = $useDate;
        }
        $this->validateLevel('request');
    }
}

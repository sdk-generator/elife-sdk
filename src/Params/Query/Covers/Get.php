<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\Covers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const array VALIDATION = [
        'page' => [
            'minimum' => 1,
        ],
        'perPage' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
    ];

    #[\SDKGenerator\Runtime\Wire('end-date')]
    public ?string $endDate;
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
    public ?\ElifeSDK\Enums\Sort\CoversEnum $sort;
    #[\SDKGenerator\Runtime\Wire('start-date')]
    public ?string $startDate;
    #[\SDKGenerator\Runtime\Wire('use-date')]
    public ?\ElifeSDK\Enums\UseDate\CoversEnum $useDate;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $endDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\OrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\Sort\CoversEnum|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startDate = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\UseDate\CoversEnum|null|\SDKGenerator\Runtime\Omitted $useDate = \SDKGenerator\Runtime\Omitted::Value)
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

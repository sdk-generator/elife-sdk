<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\JobAdverts;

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
    public ?\ElifeSDK\Enums\ShowEnum $show;

    public function __construct(\ElifeSDK\Enums\OrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\ShowEnum|null|\SDKGenerator\Runtime\Omitted $show = \SDKGenerator\Runtime\Omitted::Value)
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

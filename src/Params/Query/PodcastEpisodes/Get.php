<?php

declare(strict_types=1);

namespace ElifeSDK\Params\Query\PodcastEpisodes;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'containing[]' => 'containing',
            'order' => 'order',
            'page' => 'page',
            'per-page' => 'perPage',
        ],
    ];

    protected const array SERIALIZATION = [
        'containing[]' => 'multi',
    ];

    protected const array PROPERTY_MAP = [
        'containing[]' => 'containing',
        'per-page' => 'perPage',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'containing' => 'containing[]',
        'perPage' => 'per-page',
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
    ];

    /** @var list<string>|null */
    public ?array $containing;
    public ?\ElifeSDK\Enums\PodcastEpisodes\Get\Query\QueryOrderEnum $order;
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

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $containing
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $containing = \SDKGenerator\Runtime\Omitted::Value, \ElifeSDK\Enums\PodcastEpisodes\Get\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $perPage = \SDKGenerator\Runtime\Omitted::Value)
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
        $this->validateLevel('request');
    }
}

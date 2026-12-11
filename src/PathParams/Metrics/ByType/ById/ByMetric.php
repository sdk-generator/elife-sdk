<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById;

final class ByMetric extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'metric',
        'type',
    ];

    public string $id;
    public \ElifeSDK\Enums\MetricEnum $metric;
    public \ElifeSDK\Enums\Type\ByMetricEnum $type;

    public function __construct(string $id, \ElifeSDK\Enums\MetricEnum $metric, \ElifeSDK\Enums\Type\ByMetricEnum $type)
    {
        $this->id = $id;
        $this->metric = $metric;
        $this->type = $type;
        $this->validateLevel('request');
    }
}

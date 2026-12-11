<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionResponse> */
final class VersionByVersionCollection extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Metrics\ByType\ById\Citations\Version\ByVersion\Get\VersionByVersionResponse::class;
    protected array $array_rules = [
        'minItems' => 1,
        'uniqueItems' => true,
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Collections;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Metrics\ByType\ById\Citations\Get\ByIdCitationsResponse> */
final class ResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Metrics\ByType\ById\Citations\Get\ByIdCitationsResponse::class;
    protected array $array_rules = [
        'minItems' => 1,
        'uniqueItems' => true,
    ];
}

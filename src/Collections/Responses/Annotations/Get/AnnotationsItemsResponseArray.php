<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Responses\Annotations\Get;

/** @extends \TypedArray\TypedArray<\ElifeSDK\Responses\Annotations\Get\AnnotationsItemsResponse> */
final class AnnotationsItemsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\Responses\Annotations\Get\AnnotationsItemsResponse::class;
}

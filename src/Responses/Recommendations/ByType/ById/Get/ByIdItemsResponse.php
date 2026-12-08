<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Recommendations\ByType\ById\Get;

final class ByIdItemsResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\ItemsVariant1Response::class, \ElifeSDK\Responses\ItemsVariant2Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
    ];
}

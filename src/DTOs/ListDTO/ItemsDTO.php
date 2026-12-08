<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\ListDTO;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', \ElifeSDK\Collections\ItemsDTOVariant2Collection::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'array',
            ],
            'rules' => [
                'minItems' => 1,
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\List11;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', \ElifeSDK\Collections\Box10\ContentCollection::class];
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

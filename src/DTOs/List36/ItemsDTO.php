<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\List36;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', \ElifeSDK\Collections\Box34\ContentCollection::class];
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

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\List3;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', \ElifeSDK\Collections\OneOfAcknowledgements2Array::class];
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

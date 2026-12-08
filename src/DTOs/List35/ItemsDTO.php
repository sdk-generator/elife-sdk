<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\List35;

final class ItemsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', 'array'];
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
        ],
    ];
}

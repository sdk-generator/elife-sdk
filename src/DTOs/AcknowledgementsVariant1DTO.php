<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class AcknowledgementsVariant1DTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\OneOfAcknowledgements2::class, \ElifeSDK\DTOs\Box2::class];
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
            'required' => [
                'content',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'box',
                ],
            ],
            'members' => [
                'content',
                'doi',
                'id',
                'label',
                'title',
                'type',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class ContentVariant1DTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\OneOfContent2::class, \ElifeSDK\DTOs\Box::class];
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

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\ContentVariant1DTO::class, \ElifeSDK\DTOs\Section::class];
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
                    'section',
                ],
            ],
            'members' => [
                'content',
                'id',
                'title',
                'type',
            ],
        ],
    ];
}

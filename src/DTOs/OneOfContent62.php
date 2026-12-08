<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent62 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Content62Variant1DTO::class, \ElifeSDK\DTOs\Section34::class];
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

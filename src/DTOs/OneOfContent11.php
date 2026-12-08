<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent11 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Content11Variant1DTO::class, \ElifeSDK\DTOs\Section10::class];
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

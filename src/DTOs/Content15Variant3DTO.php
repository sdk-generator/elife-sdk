<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class Content15Variant3DTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Variant3DTOVariant1DTO::class, \ElifeSDK\DTOs\Variant3DTOVariant2DTO::class, \ElifeSDK\DTOs\Variant3DTOVariant3DTO::class, \ElifeSDK\DTOs\Variant3DTOVariant4DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'published',
                'title',
            ],
            'enum' => [
                'type' => [
                    'blog-article',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'image',
                'stage',
                'title',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'type' => [
                    'digest',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'ends',
                'id',
                'published',
                'starts',
                'title',
            ],
            'enum' => [
                'type' => [
                    'event',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'interviewee',
                'published',
                'title',
            ],
            'enum' => [
                'type' => [
                    'interview',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'blog-article' => 'ElifeSDK\\DTOs\\Variant3DTOVariant1DTO',
                'digest' => 'ElifeSDK\\DTOs\\Variant3DTOVariant2DTO',
                'event' => 'ElifeSDK\\DTOs\\Variant3DTOVariant3DTO',
                'interview' => 'ElifeSDK\\DTOs\\Variant3DTOVariant4DTO',
            ],
        ],
    ];
}

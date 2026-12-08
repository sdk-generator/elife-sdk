<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class Content64Variant3DTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant1\Variant3DTOVariant1DTO::class, \ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant2\Variant3DTOVariant2DTO::class, \ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant3\Variant3DTOVariant3DTO::class, \ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant4\Variant3DTOVariant4DTO::class, \ElifeSDK\DTOs\AllOfContent64Variant3DTOVariant5\Variant3DTOVariant5DTO::class];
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
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'status' => [
                    'final',
                    'reviewed',
                ],
                'type' => [
                    'reviewed-preprint',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'blog-article' => 'ElifeSDK\\DTOs\\AllOfContent64Variant3DTOVariant1\\Variant3DTOVariant1DTO',
                'digest' => 'ElifeSDK\\DTOs\\AllOfContent64Variant3DTOVariant2\\Variant3DTOVariant2DTO',
                'event' => 'ElifeSDK\\DTOs\\AllOfContent64Variant3DTOVariant3\\Variant3DTOVariant3DTO',
                'interview' => 'ElifeSDK\\DTOs\\AllOfContent64Variant3DTOVariant4\\Variant3DTOVariant4DTO',
                'reviewed-preprint' => 'ElifeSDK\\DTOs\\AllOfContent64Variant3DTOVariant5\\Variant3DTOVariant5DTO',
            ],
        ],
    ];
}

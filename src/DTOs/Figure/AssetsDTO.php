<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Figure;

final class AssetsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AssetsDTOVariant1DTO::class, \ElifeSDK\DTOs\AssetsDTOVariant2DTO::class, \ElifeSDK\DTOs\AssetsDTOVariant3DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'image',
                'label',
                'type',
            ],
            'enum' => [
                'inline' => [
                    false,
                ],
                'type' => [
                    'image',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'label',
                'tables',
                'type',
            ],
            'enum' => [
                'type' => [
                    'table',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'height',
                'label',
                'sources',
                'type',
                'width',
            ],
            'enum' => [
                'type' => [
                    'video',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'image' => 'ElifeSDK\\DTOs\\AssetsDTOVariant1DTO',
                'table' => 'ElifeSDK\\DTOs\\AssetsDTOVariant2DTO',
                'video' => 'ElifeSDK\\DTOs\\AssetsDTOVariant3DTO',
            ],
        ],
    ];
}

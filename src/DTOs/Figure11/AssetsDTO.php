<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Figure11;

final class AssetsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AllOfAssetsDTO2Variant1\DTO2Variant1DTO::class, \ElifeSDK\DTOs\AllOfAssetsDTO2Variant2\DTO2Variant2DTO::class, \ElifeSDK\DTOs\AllOfAssetsDTO2Variant3\DTO2Variant3DTO::class];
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
                'image' => 'ElifeSDK\\DTOs\\AllOfAssetsDTO2Variant1\\DTO2Variant1DTO',
                'table' => 'ElifeSDK\\DTOs\\AllOfAssetsDTO2Variant2\\DTO2Variant2DTO',
                'video' => 'ElifeSDK\\DTOs\\AllOfAssetsDTO2Variant3\\DTO2Variant3DTO',
            ],
        ],
    ];
}

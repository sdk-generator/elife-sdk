<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Article2;

final class CopyrightDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\DTO2Variant1DTO::class, \ElifeSDK\DTOs\DTO2Variant2DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'license',
                'statement',
            ],
            'enum' => [
                'license' => [
                    'CC0-1.0',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'holder',
                'license',
                'statement',
            ],
            'enum' => [
                'license' => [
                    'CC-BY-1.0',
                    'CC-BY-2.0',
                    'CC-BY-2.5',
                    'CC-BY-3.0',
                    'CC-BY-4.0',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'license' => [
                'CC0-1.0' => 'ElifeSDK\\DTOs\\DTO2Variant1DTO',
                'CC-BY-1.0' => 'ElifeSDK\\DTOs\\DTO2Variant2DTO',
                'CC-BY-2.0' => 'ElifeSDK\\DTOs\\DTO2Variant2DTO',
                'CC-BY-2.5' => 'ElifeSDK\\DTOs\\DTO2Variant2DTO',
                'CC-BY-3.0' => 'ElifeSDK\\DTOs\\DTO2Variant2DTO',
                'CC-BY-4.0' => 'ElifeSDK\\DTOs\\DTO2Variant2DTO',
            ],
        ],
    ];
}

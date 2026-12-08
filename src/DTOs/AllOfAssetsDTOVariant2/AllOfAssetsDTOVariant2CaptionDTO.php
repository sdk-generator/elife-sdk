<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTOVariant2;

final class AllOfAssetsDTOVariant2CaptionDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\AllOfAssetsDTOVariant2CaptionDTOVariant3\CaptionDTOVariant3DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'mathml',
                'type',
            ],
            'enum' => [
                'type' => [
                    'mathml',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'text',
                'type',
            ],
            'enum' => [
                'type' => [
                    'paragraph',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'type' => [
                    'table',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'mathml' => 'ElifeSDK\\DTOs\\MathML',
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'table' => 'ElifeSDK\\DTOs\\AllOfAssetsDTOVariant2CaptionDTOVariant3\\CaptionDTOVariant3DTO',
            ],
        ],
    ];
}

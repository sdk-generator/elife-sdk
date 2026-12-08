<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AllOfAssetsDTO3Variant2;

final class AllOfAssetsDTO3Variant2CaptionDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\OneOfSummary::class, \ElifeSDK\DTOs\AllOfAssetsDTO3Variant2CaptionDTOVariant3\CaptionDTOVariant3DTO::class];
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
            'members' => [
                'id',
                'label',
                'mathml',
                'type',
            ],
        ],
        [
            'json' => [
                'object',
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
            'members' => [
                'id',
                'tables',
                'type',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfSummary extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\List35::class];
    protected const array SELECTOR = [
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
            'required' => [
                'items',
                'prefix',
                'type',
            ],
            'enum' => [
                'prefix' => [
                    'alpha-lower',
                    'alpha-upper',
                    'bullet',
                    'none',
                    'number',
                    'roman-lower',
                    'roman-upper',
                ],
                'type' => [
                    'list',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'list' => 'ElifeSDK\\DTOs\\List35',
            ],
        ],
    ];
}

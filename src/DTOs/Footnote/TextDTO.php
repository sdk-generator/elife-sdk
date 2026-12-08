<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Footnote;

final class TextDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\MathML::class];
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
                'mathml',
                'type',
            ],
            'enum' => [
                'type' => [
                    'mathml',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'mathml' => 'ElifeSDK\\DTOs\\MathML',
            ],
        ],
    ];
}

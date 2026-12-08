<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Annotations\Get\ItemsItem;

final class ItemsItemContentResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Code::class, \ElifeSDK\DTOs\ListDTO::class, \ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\Quote::class, \ElifeSDK\DTOs\YouTubeVideo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'code',
                'type',
            ],
            'enum' => [
                'type' => [
                    'code',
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
            'required' => [
                'text',
                'type',
            ],
            'enum' => [
                'type' => [
                    'quote',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'height',
                'id',
                'type',
                'width',
            ],
            'enum' => [
                'type' => [
                    'youtube',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'code' => 'ElifeSDK\\DTOs\\Code',
                'list' => 'ElifeSDK\\DTOs\\ListDTO',
                'mathml' => 'ElifeSDK\\DTOs\\MathML',
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'quote' => 'ElifeSDK\\DTOs\\Quote',
                'youtube' => 'ElifeSDK\\DTOs\\YouTubeVideo',
            ],
        ],
    ];
}

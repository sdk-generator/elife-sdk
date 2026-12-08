<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent12 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Button::class, \ElifeSDK\DTOs\Code::class, \ElifeSDK\DTOs\Excerpt11::class, \ElifeSDK\DTOs\Figure11::class, \ElifeSDK\DTOs\Image::class, \ElifeSDK\DTOs\List11::class, \ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\Question::class, \ElifeSDK\DTOs\Quote::class, \ElifeSDK\DTOs\Table::class, \ElifeSDK\DTOs\Video::class, \ElifeSDK\DTOs\YouTubeVideo::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'text',
                'type',
                'uri',
            ],
            'enum' => [
                'type' => [
                    'button',
                ],
            ],
        ],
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
                'content',
                'type',
            ],
            'enum' => [
                'type' => [
                    'excerpt',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'assets',
                'type',
            ],
            'enum' => [
                'type' => [
                    'figure',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'image',
                'type',
            ],
            'enum' => [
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
                'answer',
                'question',
                'type',
            ],
            'enum' => [
                'type' => [
                    'question',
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
                'button' => 'ElifeSDK\\DTOs\\Button',
                'code' => 'ElifeSDK\\DTOs\\Code',
                'excerpt' => 'ElifeSDK\\DTOs\\Excerpt11',
                'figure' => 'ElifeSDK\\DTOs\\Figure11',
                'image' => 'ElifeSDK\\DTOs\\Image',
                'list' => 'ElifeSDK\\DTOs\\List11',
                'mathml' => 'ElifeSDK\\DTOs\\MathML',
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'question' => 'ElifeSDK\\DTOs\\Question',
                'quote' => 'ElifeSDK\\DTOs\\Quote',
                'table' => 'ElifeSDK\\DTOs\\Table',
                'video' => 'ElifeSDK\\DTOs\\Video',
                'youtube' => 'ElifeSDK\\DTOs\\YouTubeVideo',
            ],
        ],
    ];
}

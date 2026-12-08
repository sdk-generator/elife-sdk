<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfAcknowledgements2 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Button::class, \ElifeSDK\DTOs\Code::class, \ElifeSDK\DTOs\Excerpt3::class, \ElifeSDK\DTOs\Figshare::class, \ElifeSDK\DTOs\Figure::class, \ElifeSDK\DTOs\Image::class, \ElifeSDK\DTOs\GoogleMap::class, \ElifeSDK\DTOs\List3::class, \ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\Paragraph::class, \ElifeSDK\DTOs\Profile::class, \ElifeSDK\DTOs\Question::class, \ElifeSDK\DTOs\Quote::class, \ElifeSDK\DTOs\Table::class, \ElifeSDK\DTOs\Tweet3::class, \ElifeSDK\DTOs\Video::class, \ElifeSDK\DTOs\YouTubeVideo::class];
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
                'height',
                'id',
                'title',
                'type',
                'width',
            ],
            'enum' => [
                'type' => [
                    'figshare',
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
                'id',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'google-map',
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
                'content',
                'image',
                'type',
            ],
            'enum' => [
                'type' => [
                    'profile',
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
                'accountId',
                'accountLabel',
                'date',
                'id',
                'text',
                'type',
            ],
            'enum' => [
                'type' => [
                    'tweet',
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
                'excerpt' => 'ElifeSDK\\DTOs\\Excerpt3',
                'figshare' => 'ElifeSDK\\DTOs\\Figshare',
                'figure' => 'ElifeSDK\\DTOs\\Figure',
                'image' => 'ElifeSDK\\DTOs\\Image',
                'google-map' => 'ElifeSDK\\DTOs\\GoogleMap',
                'list' => 'ElifeSDK\\DTOs\\List3',
                'mathml' => 'ElifeSDK\\DTOs\\MathML',
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
                'profile' => 'ElifeSDK\\DTOs\\Profile',
                'question' => 'ElifeSDK\\DTOs\\Question',
                'quote' => 'ElifeSDK\\DTOs\\Quote',
                'table' => 'ElifeSDK\\DTOs\\Table',
                'tweet' => 'ElifeSDK\\DTOs\\Tweet3',
                'video' => 'ElifeSDK\\DTOs\\Video',
                'youtube' => 'ElifeSDK\\DTOs\\YouTubeVideo',
            ],
        ],
    ];
}

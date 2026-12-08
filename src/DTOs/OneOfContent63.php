<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfContent63 extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Button::class, \ElifeSDK\DTOs\Code::class, \ElifeSDK\DTOs\Excerpt35::class, \ElifeSDK\DTOs\Figshare::class, \ElifeSDK\DTOs\Figure35::class, \ElifeSDK\DTOs\Image33::class, \ElifeSDK\DTOs\GoogleMap::class, \ElifeSDK\DTOs\List36::class, \ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\OneOfSummary::class, \ElifeSDK\DTOs\Profile29::class, \ElifeSDK\DTOs\Question33::class, \ElifeSDK\DTOs\Quote33::class, \ElifeSDK\DTOs\Table33::class, \ElifeSDK\DTOs\Tweet::class, \ElifeSDK\DTOs\Video33::class, \ElifeSDK\DTOs\YouTubeVideo33::class];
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
            'members' => [
                'text',
                'type',
                'uri',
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
            'members' => [
                'code',
                'language',
                'type',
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
            'members' => [
                'cite',
                'content',
                'type',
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
            'members' => [
                'height',
                'id',
                'title',
                'type',
                'width',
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
            'members' => [
                'assets',
                'type',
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
            'members' => [
                'caption',
                'id',
                'image',
                'inline',
                'title',
                'type',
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
            'members' => [
                'id',
                'title',
                'type',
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
            'members' => [
                'items',
                'prefix',
                'type',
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
            'members' => [
                'content',
                'image',
                'type',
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
            'members' => [
                'answer',
                'question',
                'type',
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
            'members' => [
                'cite',
                'text',
                'type',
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
            'members' => [
                'attribution',
                'caption',
                'footnotes',
                'id',
                'tables',
                'title',
                'type',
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
            'members' => [
                'accountId',
                'accountLabel',
                'conversation',
                'date',
                'id',
                'mediaCard',
                'text',
                'type',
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
            'members' => [
                'attribution',
                'autoplay',
                'caption',
                'height',
                'id',
                'loop',
                'placeholder',
                'sources',
                'title',
                'type',
                'width',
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
            'members' => [
                'caption',
                'height',
                'id',
                'title',
                'type',
                'width',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Excerpt35;

final class ContentDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Code::class, \ElifeSDK\DTOs\List36::class, \ElifeSDK\DTOs\MathML::class, \ElifeSDK\DTOs\OneOfSummary::class, \ElifeSDK\DTOs\Table33::class];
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
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ItemsVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Variant3Variant1Response::class, \ElifeSDK\Responses\Variant3Variant2Response::class, \ElifeSDK\Responses\Variant3Variant3Response::class, \ElifeSDK\Responses\Variant3Variant4Response::class, \ElifeSDK\Responses\Variant3Variant5Response::class, \ElifeSDK\Responses\Variant3Variant6Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'published',
                'title',
            ],
            'enum' => [
                'type' => [
                    'blog-article',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'image',
                'published',
                'selectedCurator',
                'title',
            ],
            'enum' => [
                'type' => [
                    'collection',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'ends',
                'id',
                'published',
                'starts',
                'title',
            ],
            'enum' => [
                'type' => [
                    'event',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'interviewee',
                'published',
                'title',
            ],
            'enum' => [
                'type' => [
                    'interview',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'id',
                'image',
                'published',
                'title',
            ],
            'enum' => [
                'type' => [
                    'labs-post',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'image',
                'number',
                'published',
                'sources',
                'title',
            ],
            'enum' => [
                'type' => [
                    'podcast-episode',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'blog-article' => 'ElifeSDK\\Responses\\Variant3Variant1Response',
                'collection' => 'ElifeSDK\\Responses\\Variant3Variant2Response',
                'event' => 'ElifeSDK\\Responses\\Variant3Variant3Response',
                'interview' => 'ElifeSDK\\Responses\\Variant3Variant4Response',
                'labs-post' => 'ElifeSDK\\Responses\\Variant3Variant5Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Variant3Variant6Response',
            ],
        ],
    ];
}

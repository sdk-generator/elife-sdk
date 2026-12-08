<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfSearchItemsResponseVariant3;

final class ItemsVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Response5Variant1Response::class, \ElifeSDK\Responses\Response5Variant2Response::class, \ElifeSDK\Responses\Response5Variant3Response::class, \ElifeSDK\Responses\Response5Variant4Response::class, \ElifeSDK\Responses\Response5Variant5Response::class, \ElifeSDK\Responses\Response5Variant6Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'status' => [
                    'final',
                    'reviewed',
                ],
                'type' => [
                    'reviewed-preprint',
                ],
            ],
        ],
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
                'reviewed-preprint' => 'ElifeSDK\\Responses\\Response5Variant1Response',
                'blog-article' => 'ElifeSDK\\Responses\\Response5Variant2Response',
                'collection' => 'ElifeSDK\\Responses\\Response5Variant3Response',
                'interview' => 'ElifeSDK\\Responses\\Response5Variant4Response',
                'labs-post' => 'ElifeSDK\\Responses\\Response5Variant5Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Response5Variant6Response',
            ],
        ],
    ];
}

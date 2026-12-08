<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfCoversItemsItemResponseVariant3;

final class ItemsVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfItemsVariant3Response2Variant1\Response2Variant1Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant2\Response2Variant2Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant3\Response2Variant3Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant4\Response2Variant4Response::class, \ElifeSDK\Responses\Response2Variant5Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant6\Response2Variant6Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant7\Response2Variant7Response::class, \ElifeSDK\Responses\AllOfItemsVariant3Response2Variant8\Response2Variant8Response::class];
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
                    'press-package',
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
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'blog-article' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant1\\Response2Variant1Response',
                'collection' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant2\\Response2Variant2Response',
                'interview' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant3\\Response2Variant3Response',
                'labs-post' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant4\\Response2Variant4Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Response2Variant5Response',
                'reviewed-preprint' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant6\\Response2Variant6Response',
                'press-package' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant7\\Response2Variant7Response',
                'event' => 'ElifeSDK\\Responses\\AllOfItemsVariant3Response2Variant8\\Response2Variant8Response',
            ],
        ],
    ];
}

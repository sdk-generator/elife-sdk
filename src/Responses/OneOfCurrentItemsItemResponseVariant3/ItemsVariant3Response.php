<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfCurrentItemsItemResponseVariant3;

final class ItemsVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Response3Variant1Response::class, \ElifeSDK\Responses\Response3Variant2Response::class, \ElifeSDK\Responses\Response3Variant3Response::class, \ElifeSDK\Responses\Response3Variant4Response::class, \ElifeSDK\Responses\Response3Variant5Response::class, \ElifeSDK\Responses\Response3Variant6Response::class, \ElifeSDK\Responses\Response3Variant7Response::class, \ElifeSDK\Responses\Response3Variant8Response::class];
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
                'blog-article' => 'ElifeSDK\\Responses\\Response3Variant1Response',
                'collection' => 'ElifeSDK\\Responses\\Response3Variant2Response',
                'interview' => 'ElifeSDK\\Responses\\Response3Variant3Response',
                'labs-post' => 'ElifeSDK\\Responses\\Response3Variant4Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Response3Variant5Response',
                'reviewed-preprint' => 'ElifeSDK\\Responses\\Response3Variant6Response',
                'press-package' => 'ElifeSDK\\Responses\\Response3Variant7Response',
                'event' => 'ElifeSDK\\Responses\\Response3Variant8Response',
            ],
        ],
    ];
}

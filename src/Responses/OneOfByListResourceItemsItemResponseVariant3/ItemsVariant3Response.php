<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfByListResourceItemsItemResponseVariant3;

final class ItemsVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Response4Variant1Response::class, \ElifeSDK\Responses\Response4Variant2Response::class, \ElifeSDK\Responses\Response4Variant3Response::class, \ElifeSDK\Responses\Response4Variant4Response::class, \ElifeSDK\Responses\Response4Variant5Response::class, \ElifeSDK\Responses\Response4Variant6Response::class, \ElifeSDK\Responses\Response4Variant7Response::class, \ElifeSDK\Responses\Response4Variant8Response::class, \ElifeSDK\Responses\Response4Variant9Response::class];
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
                'image',
                'stage',
                'title',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'type' => [
                    'digest',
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
        [
            'json' => [
                'object',
            ],
            'required' => [
                'chapter',
                'episode',
                'type',
            ],
            'enum' => [
                'type' => [
                    'podcast-episode-chapter',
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
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'blog-article' => 'ElifeSDK\\Responses\\Response4Variant1Response',
                'collection' => 'ElifeSDK\\Responses\\Response4Variant2Response',
                'digest' => 'ElifeSDK\\Responses\\Response4Variant3Response',
                'event' => 'ElifeSDK\\Responses\\Response4Variant4Response',
                'interview' => 'ElifeSDK\\Responses\\Response4Variant5Response',
                'labs-post' => 'ElifeSDK\\Responses\\Response4Variant6Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Response4Variant7Response',
                'podcast-episode-chapter' => 'ElifeSDK\\Responses\\Response4Variant8Response',
                'press-package' => 'ElifeSDK\\Responses\\Response4Variant9Response',
            ],
        ],
    ];
}

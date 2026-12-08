<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfCurrentItemsItemResponse2Variant3;

final class Response2Variant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant1\Variant3Variant1Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant2\Variant3Variant2Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant3\Variant3Variant3Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant4\Variant3Variant4Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant5\Variant3Variant5Response::class, \ElifeSDK\Responses\AllOfResponse2Variant3ResponseVariant6\Variant3Variant6Response::class, \ElifeSDK\Responses\Variant3Variant7Response::class, \ElifeSDK\Responses\Variant3Variant8Response::class, \ElifeSDK\Responses\Variant3Variant9Response::class];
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
                'blog-article' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant1\\Variant3Variant1Response',
                'collection' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant2\\Variant3Variant2Response',
                'digest' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant3\\Variant3Variant3Response',
                'event' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant4\\Variant3Variant4Response',
                'interview' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant5\\Variant3Variant5Response',
                'labs-post' => 'ElifeSDK\\Responses\\AllOfResponse2Variant3ResponseVariant6\\Variant3Variant6Response',
                'podcast-episode' => 'ElifeSDK\\Responses\\Variant3Variant7Response',
                'podcast-episode-chapter' => 'ElifeSDK\\Responses\\Variant3Variant8Response',
                'press-package' => 'ElifeSDK\\Responses\\Variant3Variant9Response',
            ],
        ],
    ];
}

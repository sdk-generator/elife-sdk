<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ItemsVariant2Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Variant2Variant1Response::class, \ElifeSDK\Responses\Variant2Variant2Response::class, \ElifeSDK\Responses\Variant2Variant3Response::class, \ElifeSDK\Responses\Variant2Variant4Response::class];
    protected const array SELECTOR = [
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
                'articleTitle',
                'authorLine',
                'journal',
                'uri',
            ],
            'enum' => [
                'type' => [
                    'external-article',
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
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'collection' => 'ElifeSDK\\Responses\\Variant2Variant1Response',
                'reviewed-preprint' => 'ElifeSDK\\Responses\\Variant2Variant2Response',
                'external-article' => 'ElifeSDK\\Responses\\Variant2Variant3Response',
                'podcast-episode-chapter' => 'ElifeSDK\\Responses\\Variant2Variant4Response',
            ],
        ],
    ];
}

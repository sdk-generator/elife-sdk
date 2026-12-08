<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ItemsVariant1Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\Variant1Variant1Response::class, \ElifeSDK\Responses\Variant1Variant2Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'doi',
                'elocationId',
                'id',
                'stage',
                'title',
                'type',
                'version',
                'volume',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'status' => [
                    'poa',
                ],
                'type' => [
                    'correction',
                    'editorial',
                    'expression-concern',
                    'feature',
                    'insight',
                    'registered-report',
                    'replication-study',
                    'research-advance',
                    'research-article',
                    'research-communication',
                    'retraction',
                    'review-article',
                    'scientific-correspondence',
                    'short-report',
                    'tools-resources',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'doi',
                'elocationId',
                'id',
                'stage',
                'title',
                'type',
                'version',
                'volume',
            ],
            'enum' => [
                'stage' => [
                    'preview',
                    'published',
                ],
                'status' => [
                    'vor',
                ],
                'type' => [
                    'correction',
                    'editorial',
                    'expression-concern',
                    'feature',
                    'insight',
                    'registered-report',
                    'replication-study',
                    'research-advance',
                    'research-article',
                    'research-communication',
                    'retraction',
                    'review-article',
                    'scientific-correspondence',
                    'short-report',
                    'tools-resources',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'status' => [
                'poa' => 'ElifeSDK\\Responses\\Variant1Variant1Response',
                'vor' => 'ElifeSDK\\Responses\\Variant1Variant2Response',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Digests\ById\Get\AllOfResponse;

final class RelatedContentResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PoASnippet10::class, \ElifeSDK\DTOs\Article\VoRSnippet10::class];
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
                'poa' => 'ElifeSDK\\DTOs\\Article\\PoASnippet10',
                'vor' => 'ElifeSDK\\DTOs\\Article\\VoRSnippet10',
            ],
        ],
    ];
}

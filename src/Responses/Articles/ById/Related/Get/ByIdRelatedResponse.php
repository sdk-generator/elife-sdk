<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Related\Get;

final class ByIdRelatedResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PoASnippet::class, \ElifeSDK\DTOs\Article\VoRSnippet::class, \ElifeSDK\Responses\RelatedVariant3Response::class, \ElifeSDK\Responses\RelatedVariant4Response::class];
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
    ];
}

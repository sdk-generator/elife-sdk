<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\Get;

final class VersionsVersionsResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PrePrintVersionSnippet::class, \ElifeSDK\DTOs\Article\PoASnippet7::class, \ElifeSDK\DTOs\Article\VoRSnippet7::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'date',
                'description',
                'status',
                'uri',
            ],
            'enum' => [
                'status' => [
                    'preprint',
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
                'preprint' => 'ElifeSDK\\DTOs\\Article\\PrePrintVersionSnippet',
                'poa' => 'ElifeSDK\\DTOs\\Article\\PoASnippet7',
                'vor' => 'ElifeSDK\\DTOs\\Article\\VoRSnippet7',
            ],
        ],
    ];
}

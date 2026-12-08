<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Highlights\ByListResource\Get\ItemsItem;

final class ByListResourceItemsItemResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\Article\PoASnippet::class, \ElifeSDK\DTOs\Article\VoRSnippet::class, \ElifeSDK\Responses\OneOfByListResourceItemsItemResponseVariant3\ItemsVariant3Response::class];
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
            'members' => [
                'authorLine',
                'doi',
                'elocationId',
                'id',
                'image',
                'pdf',
                'published',
                'researchOrganisms',
                'stage',
                'status',
                'statusDate',
                'subjects',
                'title',
                'titlePrefix',
                'type',
                'version',
                'versionDate',
                'volume',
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
            'deep' => [
                'elifeAssessment' => [
                    'json' => [
                        'object',
                    ],
                    'required' => [
                        'content',
                        'title',
                    ],
                    'deep' => [
                        'significance' => [
                            'json' => [
                                'array',
                            ],
                            'items' => [
                                'json' => [
                                    'string',
                                ],
                                'rules' => [
                                    'enum' => [
                                        'fundamental',
                                        'important',
                                        'landmark',
                                        'useful',
                                        'valuable',
                                    ],
                                ],
                            ],
                        ],
                        'strength' => [
                            'json' => [
                                'array',
                            ],
                            'items' => [
                                'json' => [
                                    'string',
                                ],
                                'rules' => [
                                    'enum' => [
                                        'compelling',
                                        'convincing',
                                        'exceptional',
                                        'inadequate',
                                        'incomplete',
                                        'solid',
                                    ],
                                ],
                            ],
                            'rules' => [
                                'minItems' => 1,
                            ],
                        ],
                    ],
                ],
            ],
            'members' => [
                'authorLine',
                'curationLabels',
                'doi',
                'doiVersion',
                'elifeAssessment',
                'elocationId',
                'figuresPdf',
                'id',
                'image',
                'impactStatement',
                'pdf',
                'published',
                'researchOrganisms',
                'reviewedDate',
                'stage',
                'status',
                'statusDate',
                'subjects',
                'title',
                'titlePrefix',
                'type',
                'version',
                'versionDate',
                'volume',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
    ];
}

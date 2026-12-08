<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseReferencesResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfAllOfArticleVorResponseReferencesResponse2Variant1\Response2Variant1Response::class, \ElifeSDK\Responses\AllOfAllOfArticleVorResponseReferencesResponse2Variant2\Response2Variant2Response::class, \ElifeSDK\Responses\Response2Variant3Response::class, \ElifeSDK\Responses\Response2Variant4Response::class, \stdClass::class, \ElifeSDK\Responses\Response2Variant6Response::class, \ElifeSDK\Responses\Response2Variant7Response::class, \ElifeSDK\Responses\Response2Variant8Response::class, \ElifeSDK\Responses\Response2Variant9Response::class, \ElifeSDK\Responses\Response2Variant10Response::class, \ElifeSDK\Responses\Response2Variant11Response::class, \ElifeSDK\Responses\Response2Variant12Response::class, \ElifeSDK\Responses\Response2Variant13Response::class, \ElifeSDK\Responses\Response2Variant14Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'bookTitle',
                'date',
                'id',
                'publisher',
                'type',
            ],
            'enum' => [
                'type' => [
                    'book',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'bookTitle',
                'date',
                'discriminator',
                'doi',
                'edition',
                'editors',
                'editorsEtAl',
                'id',
                'isbn',
                'pmid',
                'publisher',
                'type',
                'volume',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'bookTitle',
                'chapterTitle',
                'date',
                'id',
                'pages',
                'publisher',
                'type',
            ],
            'enum' => [
                'type' => [
                    'book-chapter',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'bookTitle',
                'chapterTitle',
                'date',
                'discriminator',
                'doi',
                'edition',
                'editors',
                'editorsEtAl',
                'id',
                'isbn',
                'pages',
                'pmid',
                'publisher',
                'type',
                'volume',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'authors',
                'authorsType',
                'date',
                'id',
                'title',
                'type',
                'uri',
            ],
            'enum' => [
                'authorsType' => [
                    'authors',
                    'collaborators',
                    'sponsors',
                ],
                'type' => [
                    'clinical-trial',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'authorsType',
                'date',
                'discriminator',
                'id',
                'title',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'articleTitle',
                'authors',
                'conference',
                'date',
                'id',
                'type',
            ],
            'enum' => [
                'type' => [
                    'conference-proceeding',
                ],
            ],
            'members' => [
                'articleTitle',
                'authors',
                'authorsEtAl',
                'conference',
                'date',
                'discriminator',
                'doi',
                'id',
                'pages',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'articleTitle',
                'authors',
                'date',
                'id',
                'journal',
                'type',
            ],
            'enum' => [
                'type' => [
                    'journal',
                ],
            ],
            'members' => [
                'articleTitle',
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'doi',
                'id',
                'journal',
                'pages',
                'pmid',
                'type',
                'volume',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'country',
                'date',
                'id',
                'inventors',
                'patentType',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'patent',
                ],
            ],
            'members' => [
                'assignees',
                'assigneesEtAl',
                'country',
                'date',
                'discriminator',
                'id',
                'inventors',
                'inventorsEtAl',
                'number',
                'patentType',
                'title',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'articleTitle',
                'authors',
                'date',
                'id',
                'pages',
                'periodical',
                'type',
            ],
            'enum' => [
                'type' => [
                    'periodical',
                ],
            ],
            'members' => [
                'articleTitle',
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'id',
                'pages',
                'periodical',
                'type',
                'uri',
                'volume',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'articleTitle',
                'authors',
                'date',
                'id',
                'source',
                'type',
                'uri',
            ],
            'enum' => [
                'type' => [
                    'preprint',
                ],
            ],
            'members' => [
                'articleTitle',
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'doi',
                'id',
                'source',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'authors',
                'date',
                'id',
                'publisher',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'report',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'doi',
                'id',
                'isbn',
                'pmid',
                'publisher',
                'title',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'authors',
                'date',
                'id',
                'publisher',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'software',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'id',
                'publisher',
                'title',
                'type',
                'uri',
                'version',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'author',
                'date',
                'id',
                'publisher',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'thesis',
                ],
            ],
            'members' => [
                'author',
                'date',
                'discriminator',
                'doi',
                'id',
                'publisher',
                'title',
                'type',
                'uri',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'authors',
                'date',
                'id',
                'title',
                'type',
                'uri',
            ],
            'enum' => [
                'type' => [
                    'web',
                ],
            ],
            'members' => [
                'accessed',
                'authors',
                'authorsEtAl',
                'date',
                'discriminator',
                'id',
                'title',
                'type',
                'uri',
                'website',
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'authors',
                'date',
                'id',
                'title',
                'type',
            ],
            'enum' => [
                'type' => [
                    'unknown',
                ],
            ],
            'members' => [
                'authors',
                'authorsEtAl',
                'date',
                'details',
                'discriminator',
                'id',
                'title',
                'type',
                'uri',
            ],
        ],
    ];
}

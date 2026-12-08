<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Articles\ById\Versions\ByVersion\Get\AllOfArticleVorResponse;

final class AllOfArticleVorResponseCopyrightResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfAllOfArticleVorResponseCopyrightResponse2Variant1\Response2Variant1Response::class, \ElifeSDK\Responses\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\Response2Variant2Response::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'license',
                'statement',
            ],
            'enum' => [
                'license' => [
                    'CC0-1.0',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'holder',
                'license',
                'statement',
            ],
            'enum' => [
                'license' => [
                    'CC-BY-1.0',
                    'CC-BY-2.0',
                    'CC-BY-2.5',
                    'CC-BY-3.0',
                    'CC-BY-4.0',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'license' => [
                'CC0-1.0' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant1\\Response2Variant1Response',
                'CC-BY-1.0' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\\Response2Variant2Response',
                'CC-BY-2.0' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\\Response2Variant2Response',
                'CC-BY-2.5' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\\Response2Variant2Response',
                'CC-BY-3.0' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\\Response2Variant2Response',
                'CC-BY-4.0' => 'ElifeSDK\\Responses\\AllOfAllOfArticleVorResponseCopyrightResponse2Variant2\\Response2Variant2Response',
            ],
        ],
    ];
}

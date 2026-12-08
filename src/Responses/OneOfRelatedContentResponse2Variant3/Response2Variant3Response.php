<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\OneOfRelatedContentResponse2Variant3;

final class Response2Variant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfResponse2Variant3Response2Variant1\Response2Variant1Response::class];
    protected const array SELECTOR = [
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
    ];
}

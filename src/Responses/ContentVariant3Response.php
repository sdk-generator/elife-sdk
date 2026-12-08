<?php

declare(strict_types=1);

namespace ElifeSDK\Responses;

final class ContentVariant3Response extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\Responses\AllOfContentVariant3ResponseVariant1\Variant3Variant1Response::class];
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
    ];
}

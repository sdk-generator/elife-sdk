<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

final class OneOfPages extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\PagesVariant1DTO::class, 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'first',
                'last',
                'range',
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'minLength' => 1,
            ],
        ],
    ];
}

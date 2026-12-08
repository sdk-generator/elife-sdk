<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding2\AwardsItem;

final class RecipientsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\AllOfRecipientsDTO2Variant1\DTO2Variant1DTO::class, \ElifeSDK\DTOs\RecipientsDTO2Variant2\DTO2Variant2DTO::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'name',
                'type',
            ],
            'enum' => [
                'type' => [
                    'person',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'name',
                'type',
            ],
            'enum' => [
                'type' => [
                    'group',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'person' => 'ElifeSDK\\DTOs\\AllOfRecipientsDTO2Variant1\\DTO2Variant1DTO',
                'group' => 'ElifeSDK\\DTOs\\RecipientsDTO2Variant2\\DTO2Variant2DTO',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Funding\AwardsItem;

final class RecipientsDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\RecipientsDTOVariant1DTO::class, \ElifeSDK\DTOs\RecipientsDTOVariant2DTO::class];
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
                'person' => 'ElifeSDK\\DTOs\\RecipientsDTOVariant1DTO',
                'group' => 'ElifeSDK\\DTOs\\RecipientsDTOVariant2DTO',
            ],
        ],
    ];
}

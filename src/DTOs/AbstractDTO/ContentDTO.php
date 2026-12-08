<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\AbstractDTO;

final class ContentDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\ContentDTOVariant1DTO::class, \ElifeSDK\DTOs\Paragraph::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'type' => [
                    'section',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'text',
                'type',
            ],
            'enum' => [
                'type' => [
                    'paragraph',
                ],
            ],
        ],
    ];
    protected const array MAP = [
        'object' => [
            'type' => [
                'section' => 'ElifeSDK\\DTOs\\ContentDTOVariant1DTO',
                'paragraph' => 'ElifeSDK\\DTOs\\Paragraph',
            ],
        ],
    ];
}

<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs\Footnote33;

final class TextDTO extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\ElifeSDK\DTOs\OneOfSummary::class, \ElifeSDK\DTOs\MathML::class];
    protected const array SELECTOR = [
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
                'mathml',
                'type',
            ],
            'enum' => [
                'type' => [
                    'mathml',
                ],
            ],
            'members' => [
                'id',
                'label',
                'mathml',
                'type',
            ],
        ],
    ];
}

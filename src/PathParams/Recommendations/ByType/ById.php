<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Recommendations\ByType;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'type',
    ];

    public string $id;
    public \ElifeSDK\Enums\Type\IdCitationsEnum $type;

    public function __construct(string $id, \ElifeSDK\Enums\Type\IdCitationsEnum $type)
    {
        $this->id = $id;
        $this->type = $type;
        $this->validateLevel('request');
    }
}

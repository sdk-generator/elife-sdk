<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById;

final class Citations extends \SDKGenerator\Runtime\PathParams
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

<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Metrics\ByType\ById\Citations\Version;

final class ByVersion extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'type',
        'version',
    ];

    protected const array VALIDATION = [
        'version' => [
            'minimum' => 1,
        ],
    ];

    public string $id;
    public \ElifeSDK\Enums\Type\IdCitationsEnum $type;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }

    public function __construct(string $id, \ElifeSDK\Enums\Type\IdCitationsEnum $type, int $version)
    {
        $this->id = $id;
        $this->type = $type;
        $this->version = $version;
        $this->validateLevel('request');
    }
}

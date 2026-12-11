<?php

declare(strict_types=1);

namespace ElifeSDK\PathParams\Articles\ById\Versions;

final class ByVersion extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    protected const array VALIDATION = [
        'version' => [
            'minimum' => 1,
        ],
    ];

    public int $id;
    public int $version {
        set {
            $this->assigning('version', $value);
            $this->version = $value;
        }
    }

    public function __construct(int $id, int $version)
    {
        $this->id = $id;
        $this->version = $version;
        $this->validateLevel('request');
    }
}

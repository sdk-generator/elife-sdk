<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Covers\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Enums\Covers\Current\Get\Response200\Items\Item\Item\Option10Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option10 extends DTO
{
    public Option10Type $type;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $ends;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $starts;

    #[Pattern('^[A-Za-z]+(/[A-Za-z_-]+)+$')]
    public string $timezone;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;

    public string $uri;
}

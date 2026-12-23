<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Community\Get\Response200\Items\Item;

use \ElifeSDK\Enums\Community\Get\Response200\Items\Item\Option5Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option5 extends DTO
{
    public Option5Type $type;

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

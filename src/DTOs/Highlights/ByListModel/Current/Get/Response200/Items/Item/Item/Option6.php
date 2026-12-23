<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Enums\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item\Option6Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option6 extends DTO
{
    public Option6Type $type;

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

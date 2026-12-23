<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Enums\Type10;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetPromotionalCollectionsByIdResponse200ContentItemOption5 extends DTO
{
    public Type10 $type;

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

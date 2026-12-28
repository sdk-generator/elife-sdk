<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Search\Get;

use \ElifeSDK\Collections\NumberOfResultsWithEachSubjectArray;
use \ElifeSDK\Collections\Search\Get\Response200\Items;
use \ElifeSDK\DTOs\Search\V2\ContentTypes;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public Items $items;

    #[Required]
    public NumberOfResultsWithEachSubjectArray $subjects;

    #[Required, Range(min: 0)]
    public int $total;

    #[Required]
    public ContentTypes $types;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Search\Get;

use \ElifeSDK\Collections\{GetSearchResponse200Items, GetSearchResponse200Subjects};
use \ElifeSDK\DTOs\ContentTypesFebb816ade;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"items":{"uniqueItems":true},"subjects":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetSearchResponse200Items $items;

    #[Required]
    public GetSearchResponse200Subjects $subjects;

    #[Required, Range(min: 0)]
    public int $total;

    #[Required]
    public ContentTypesFebb816ade $types;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\Get;

use \ElifeSDK\Collections\GetArticlesByIdVersionsResponse200Versions;
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"dependentRequired":{"received":["accepted"],"accepted":["received"]}}]}')]
final class Response200 extends DTO
{
    public string $accepted;

    public string $received;

    public string $sentForReview;

    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsResponse200Versions $versions;
}

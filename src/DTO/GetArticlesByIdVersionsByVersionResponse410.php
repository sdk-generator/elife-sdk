<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"type":{"allOf":[{"type":"string","oneOf":[{"enum":["about:blank"]},{"format":"uri"}]}]}}}')]
final class GetArticlesByIdVersionsByVersionResponse410 extends DTO
{
    public string $detail;

    #[Required]
    public string $title;

    public string $type;
}

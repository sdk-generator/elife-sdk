<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\Get;

use \ElifeSDK\Collections\Articles\ById\Versions\Get\Response200\Versions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $accepted;

    public string $received;

    public string $sentForReview;

    #[Required, Length(min: 1)]
    public Versions $versions;
}

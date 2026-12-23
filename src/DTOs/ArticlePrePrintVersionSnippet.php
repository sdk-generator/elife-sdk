<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ArticlePrePrintVersionSnippet extends DTO
{
    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $date;

    #[Required]
    public string $description;

    #[Wire('status')]
    public const string STATUS = 'preprint';

    #[Required]
    public string $uri;
}

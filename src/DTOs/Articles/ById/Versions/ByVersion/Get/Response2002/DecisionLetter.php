<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002;

use \ElifeSDK\Collections\{
    GetArticlesByIdVersionsByVersionResponse2002DecisionLetterContent,
    GetArticlesByIdVersionsByVersionResponse2002DecisionLetterDescription
};
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DecisionLetter extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002DecisionLetterContent $content;

    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002DecisionLetterDescription $description;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;
}

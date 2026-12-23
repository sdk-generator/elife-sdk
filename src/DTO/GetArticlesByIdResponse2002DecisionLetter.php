<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\{
    GetArticlesByIdResponse2002DecisionLetterContent, GetArticlesByIdResponse2002DecisionLetterDescription
};
use \SDKRuntime\Attributes\{Items, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetArticlesByIdResponse2002DecisionLetter extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdResponse2002DecisionLetterContent $content;

    #[Required, Items(min: 1)]
    public GetArticlesByIdResponse2002DecisionLetterDescription $description;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Pattern('^[^\\s]+$')]
    public string $id;
}

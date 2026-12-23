<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response2002\References\Item;

use \ElifeSDK\Collections\GetArticlesByIdVersionsByVersionResponse2002ReferencesItemOption3Authors;
use \ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get\Response2002\References\Item\Option3AuthorsType;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Required, Items(min: 1)]
    public GetArticlesByIdVersionsByVersionResponse2002ReferencesItemOption3Authors $authors;

    public bool $authorsEtAl;

    #[Required]
    public Option3AuthorsType $authorsType;

    #[Required, Length(min: 1)]
    public string $title;

    #[Wire('type')]
    public const string TYPE = 'clinical-trial';

    #[Required]
    public string $uri;

    #[Required, Pattern('^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$')]
    public string $date;

    #[Pattern('^[a-z]+$')]
    public string $discriminator;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;
}

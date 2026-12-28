<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\References\Item;

use \ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\References\Item\Option4\Authors;
use \ElifeSDK\DTOs\Place;
use \ElifeSDK\DTOs\Pages\Option1;
use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Required, Length(min: 1)]
    public string $articleTitle;

    #[Required, Length(min: 1)]
    public Authors $authors;

    public bool $authorsEtAl;

    #[Required]
    public Place $conference;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    public string|Option1 $pages;

    #[Wire('type')]
    public const string TYPE = 'conference-proceeding';

    public string $uri;

    #[Required, Pattern('^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$')]
    public string $date;

    #[Pattern('^[a-z]+$')]
    public string $discriminator;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;
}

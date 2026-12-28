<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\References\Item;

use \ElifeSDK\Collections\Book\{Authors, Editors};
use \ElifeSDK\DTOs\Place;
use \ElifeSDK\DTOs\Pages\Option1;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Required, Length(min: 1)]
    public Authors $authors;

    #[Required, Length(min: 1)]
    public string $chapterTitle;

    #[Required, Length(min: 1)]
    public Editors $editors;

    #[Required]
    public string|Option1 $pages;

    #[Wire('type')]
    public const string TYPE = 'book-chapter';

    public bool $authorsEtAl;

    #[Required, Length(min: 1)]
    public string $bookTitle;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Length(min: 1)]
    public string $edition;

    public bool $editorsEtAl;

    #[Pattern('^(?=[0-9X]{10}$|(?=(?:[0-9]+[-]){3})[-0-9X]{13}$|97[89][0-9]{10}$|(?=(?:[0-9]+[-]){4})[-0-9]{17}$)(?:97[89][-]?)?[0-9]{1,5}[-]?[0-9]+[-]?[0-9]+[-]?[0-9X]$')]
    public string $isbn;

    #[Range(min: 1)]
    public int $pmid;

    #[Required]
    public Place $publisher;

    #[Length(min: 1)]
    public string $volume;

    #[Required, Pattern('^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$')]
    public string $date;

    #[Pattern('^[a-z]+$')]
    public string $discriminator;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;
}

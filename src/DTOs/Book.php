<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\Book\{Authors, Editors};
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Book extends DTO
{
    #[Length(min: 1)]
    public Authors $authors;

    public bool $authorsEtAl;

    #[Required, Length(min: 1)]
    public string $bookTitle;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Length(min: 1)]
    public string $edition;

    #[Length(min: 1)]
    public Editors $editors;

    public bool $editorsEtAl;

    #[Pattern('^(?=[0-9X]{10}$|(?=(?:[0-9]+[-]){3})[-0-9X]{13}$|97[89][0-9]{10}$|(?=(?:[0-9]+[-]){4})[-0-9]{17}$)(?:97[89][-]?)?[0-9]{1,5}[-]?[0-9]+[-]?[0-9]+[-]?[0-9X]$')]
    public string $isbn;

    #[Range(min: 1)]
    public int $pmid;

    #[Required]
    public Place $publisher;

    #[Length(min: 1)]
    public string $volume;
}

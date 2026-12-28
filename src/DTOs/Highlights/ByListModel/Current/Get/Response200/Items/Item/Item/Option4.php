<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Collections\SubjectSnippetArray;
use \ElifeSDK\DTOs\ItemsCollectionSnippet\{Image, SelectedCurator};
use \SDKRuntime\Attributes\{Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'collection';

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public SelectedCurator $selectedCurator;

    public SubjectSnippetArray $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

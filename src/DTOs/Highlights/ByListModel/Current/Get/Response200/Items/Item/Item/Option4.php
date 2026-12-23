<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item;

use \ElifeSDK\Collections\CollectionSnippet0346f1f019Subjects;
use \ElifeSDK\DTOs\CollectionSnippet0346f1f019\{Image, SelectedCurator};
use \ElifeSDK\Enums\Highlights\ByListModel\Current\Get\Response200\Items\Item\Item\Option4Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    public Option4Type $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public SelectedCurator $selectedCurator;

    public CollectionSnippet0346f1f019Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

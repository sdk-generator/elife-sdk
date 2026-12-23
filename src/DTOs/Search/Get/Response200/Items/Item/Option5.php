<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Search\Get\Response200\Items\Item;

use \ElifeSDK\Collections\CollectionSnippet0346f1f019Subjects;
use \ElifeSDK\DTOs\CollectionSnippet0346f1f019\{Image, SelectedCurator};
use \ElifeSDK\Enums\Search\Get\Response200\Items\Item\Option5Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option5 extends DTO
{
    public Option5Type $type;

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

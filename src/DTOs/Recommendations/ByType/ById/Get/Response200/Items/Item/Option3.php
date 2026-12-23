<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Recommendations\ByType\ById\Get\Response200\Items\Item;

use \ElifeSDK\Collections\CollectionSnippet0346f1f019Subjects;
use \ElifeSDK\DTOs\CollectionSnippet0346f1f019\{Image, SelectedCurator};
use \ElifeSDK\Enums\Recommendations\ByType\ById\Get\Response200\Items\Item\Option3Type;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    public Option3Type $type;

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

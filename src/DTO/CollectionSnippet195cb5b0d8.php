<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\CollectionSnippet195cb5b0d8Subjects;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CollectionSnippet195cb5b0d8 extends DTO
{
    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public CollectionSnippet195cb5b0d8Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public CollectionSnippet195cb5b0d8SelectedCurator $selectedCurator;

    public CollectionSnippet195cb5b0d8Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\CollectionSnippet0346f1f019Subjects;
use \ElifeSDK\Enums\Type13;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetHighlightsByListCurrentResponse200ItemsItemItemOption4 extends DTO
{
    public Type13 $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public CollectionSnippet0346f1f019Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public CollectionSnippet0346f1f019SelectedCurator $selectedCurator;

    public CollectionSnippet0346f1f019Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

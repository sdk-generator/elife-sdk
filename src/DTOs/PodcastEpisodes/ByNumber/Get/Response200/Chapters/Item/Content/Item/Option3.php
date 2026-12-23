<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodes\ByNumber\Get\Response200\Chapters\Item\Content\Item;

use \ElifeSDK\Collections\CollectionSnippetD1c6896e24Subjects;
use \ElifeSDK\DTOs\CollectionSnippetD1c6896e24\{Image, SelectedCurator};
use \ElifeSDK\Enums\PodcastEpisodes\ByNumber\Get\Response200\Chapters\Item\Content\Item\Option3Type;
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

    public CollectionSnippetD1c6896e24Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

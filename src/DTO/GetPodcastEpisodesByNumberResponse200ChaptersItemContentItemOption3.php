<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \ElifeSDK\Collections\CollectionSnippetD1c6896e24Subjects;
use \ElifeSDK\Enums\Type12;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class GetPodcastEpisodesByNumberResponse200ChaptersItemContentItemOption3 extends DTO
{
    public Type12 $type;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    #[Required]
    public CollectionSnippetD1c6896e24Image $image;

    public string $impactStatement;

    #[Required, Pattern('^....-..-..T..:..:..Z$')]
    public string $published;

    #[Required]
    public CollectionSnippetD1c6896e24SelectedCurator $selectedCurator;

    public CollectionSnippetD1c6896e24Subjects $subjects;

    #[Required]
    public string $title;

    #[Pattern('^....-..-..T..:..:..Z$')]
    public string $updated;
}

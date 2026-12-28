<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\ItemsCollectionSnippet;

use \ElifeSDK\DTOs\{IIIFImage, Name, Type};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class SelectedCurator extends DTO
{
    #[Required]
    public Name $name;

    #[Pattern('^[0-9]{4}-[0-9]{4}-[0-9]{4}-[0-9]{3}[0-9X]$')]
    public string $orcid;

    #[Required, Pattern('^[a-z0-9-]+$')]
    public string $id;

    public IIIFImage $image;

    #[Required]
    public Type $type;

    public bool $etAl;
}

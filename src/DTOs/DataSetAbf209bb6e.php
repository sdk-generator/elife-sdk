<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\Collections\DataSetAbf209bb6eAuthors;
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class DataSetAbf209bb6e extends DTO
{
    #[Required, Items(min: 1)]
    public DataSetAbf209bb6eAuthors $authors;

    public bool $authorsEtAl;

    #[Length(min: 1)]
    public string $dataId;

    #[Required, Pattern('^[1-2][0-9]{3}(-((0[1-9])|(1[0-2]))(-((0[1-9])|([1-2][0-9])|(3[0-1])))?)?$')]
    public string $date;

    #[Length(min: 1)]
    public string $details;

    #[Pattern('^10[.][0-9]{4,}[^\\s"/<>]*/[^\\s"]+$')]
    public string $doi;

    #[Required, Pattern('^[^\\s]+$')]
    public string $id;

    #[Required, Length(min: 1)]
    public string $title;

    public string $uri;
}

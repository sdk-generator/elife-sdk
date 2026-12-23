<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\PodcastEpisodeSnippetDe65200b08\Sources;

use \SDKRuntime\Attributes\{NullableField, Pattern, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"mediaType":{"anyOf":[{"type":"null"},{"allOf":[{"allOf":[{"type":"string","pattern":"^([a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+/[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+)(; *[a-zA-Z0-9!#$%^&\\\\*_\\\\-\\\\+{}\\\\|\'.`~]+=(([a-zA-Z0-9\\\\.\\\\-]+)|(\\".+\\")))*$"},{"pattern":"^audio/"}]}]}]}}}')]
final class Item extends DTO
{
    #[Required, NullableField]
    public mixed $mediaType;

    #[Required, Pattern('^https://')]
    public string $uri;
}

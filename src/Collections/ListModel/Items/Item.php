<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ListModel\Items;

use \ElifeSDK\DTOs\{
    Button, Code, Excerpt, Figshare, Figure, GoogleMap, Image, ListModel, MathML, Paragraph, Profile, Question, Quote,
    Table, Tweet, Video, YouTubeVideo
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt|Figshare|Figure|Image|GoogleMap|ListModel|MathML|Paragraph|Profile|Question|Quote|Table|Tweet|Video|YouTubeVideo $type;
}

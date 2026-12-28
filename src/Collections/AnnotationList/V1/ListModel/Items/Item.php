<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\AnnotationList\V1\ListModel\Items;

use \ElifeSDK\DTOs\{
    Button, Code, Figshare, Figure, GoogleMap, Image, MathML, Paragraph, Profile, Question, Quote, Table, Tweet, Video,
    YouTubeVideo
};
use \ElifeSDK\DTOs\AnnotationList\V1\{Excerpt, ListModel};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt|Figshare|Figure|Image|GoogleMap|ListModel|MathML|Paragraph|Profile|Question|Quote|Table|Tweet|Video|YouTubeVideo $type;
}

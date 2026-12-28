<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Footnote;
use \TypedArray\TypedCollection;

final class FootnoteArray extends TypedCollection
{
    protected Footnote $type;
}

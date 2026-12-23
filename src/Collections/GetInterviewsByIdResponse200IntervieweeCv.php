<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Interviews\ById\Get\Response200\Interviewee\Cv\Item;
use \TypedArray\TypedCollection;

final class GetInterviewsByIdResponse200IntervieweeCv extends TypedCollection
{
    protected Item $type;
}

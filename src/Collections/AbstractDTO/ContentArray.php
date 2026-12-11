<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\AbstractDTO;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\AbstractDTO\ContentDTO> */
final class ContentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\AbstractDTO\ContentDTO::class;
}

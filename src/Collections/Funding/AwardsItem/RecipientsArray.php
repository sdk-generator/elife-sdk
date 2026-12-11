<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding\AwardsItem;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Funding\AwardsItem\RecipientsDTO> */
final class RecipientsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding\AwardsItem\RecipientsDTO::class;
}

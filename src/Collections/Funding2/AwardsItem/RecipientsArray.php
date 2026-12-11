<?php

declare(strict_types=1);

namespace ElifeSDK\Collections\Funding2\AwardsItem;

/** @extends \TypedArray\TypedArray<\ElifeSDK\DTOs\Funding2\AwardsItem\RecipientsDTO> */
final class RecipientsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \ElifeSDK\DTOs\Funding2\AwardsItem\RecipientsDTO::class;
}
